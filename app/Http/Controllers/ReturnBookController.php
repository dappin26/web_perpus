<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\Book;
use App\Models\ReturnBook;
use Carbon\Carbon;

class ReturnBookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $returnedBooks = ReturnBook::with(['loan.user', 'loan.book'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('admin.return-books.index', compact('returnedBooks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $activeLoans = Loan::with(['user', 'book'])
            ->where('status', 'approved')
            ->orderBy('tanggal_kembali', 'asc')
            ->get();
            
        return view('admin.return-books.create', compact('activeLoans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'loan_id' => 'required|exists:loans,id',
            'kondisi' => 'required|in:baik,rusak,hilang',
            'denda' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string|max:255',
        ]);
        
        // Find the loan
        $loan = Loan::findOrFail($request->loan_id);
        
        // Check if loan is already returned
        if ($loan->status !== 'approved') {
            return back()->with('error', 'Buku ini sudah dikembalikan atau tidak dalam status peminjaman aktif');
        }
        
        // Create return record
        $returnBook = new ReturnBook();
        $returnBook->loan_id = $loan->id;
        $returnBook->tanggal_pengembalian = Carbon::now()->format('Y-m-d');
        $returnBook->kondisi = $request->kondisi;
        $returnBook->denda = $request->denda ?? 0;
        $returnBook->keterangan = $request->keterangan;
        $returnBook->save();
        
        // Update loan status
        $loan->status = 'returned';
        $loan->tanggal_pengembalian = Carbon::now()->format('Y-m-d');
        $loan->save();
        
        // Update book status
        $book = Book::findOrFail($loan->book_id);
        $book->status = 'available';
        $book->save();
        
        return redirect()->route('admin.pengembalian')->with('success', 'Buku berhasil dikembalikan');
    }

    /**
     * Return a book quickly from active loans page
     */
    public function quickReturn($id)
    {
        // Find the loan
        $loan = Loan::findOrFail($id);
        
        // Check if loan is already returned
        if ($loan->status !== 'approved') {
            return back()->with('error', 'Buku ini sudah dikembalikan atau tidak dalam status peminjaman aktif');
        }
        
        // Create return record
        $returnBook = new ReturnBook();
        $returnBook->loan_id = $loan->id;
        $returnBook->tanggal_pengembalian = Carbon::now()->format('Y-m-d');
        $returnBook->kondisi = 'baik'; // Default condition
        $returnBook->denda = 0;
        $returnBook->save();
        
        // Update loan status
        $loan->status = 'returned';
        $loan->tanggal_pengembalian = Carbon::now()->format('Y-m-d');
        $loan->save();
        
        // Update book status
        $book = Book::findOrFail($loan->book_id);
        $book->status = 'available';
        $book->save();
        
        return back()->with('peminjaman_action', 'Buku telah dikembalikan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $returnBook = ReturnBook::with(['loan.user', 'loan.book'])->findOrFail($id);
        return view('admin.return-books.show', compact('returnBook'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $returnBook = ReturnBook::findOrFail($id);
        return view('admin.return-books.edit', compact('returnBook'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'kondisi' => 'required|in:baik,rusak,hilang',
            'denda' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string|max:255',
        ]);
        
        $returnBook = ReturnBook::findOrFail($id);
        $returnBook->update([
            'kondisi' => $request->kondisi,
            'denda' => $request->denda ?? 0,
            'keterangan' => $request->keterangan,
        ]);
        
        return redirect()->route('admin.return-books.index')->with('success', 'Data pengembalian berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
