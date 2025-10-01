<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\Book;
use App\Models\User;
use Carbon\Carbon;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Get all available books for borrowing
        $books = Book::where('status', Book::STATUS_TERSEDIA)->get();
        return view('siswa.peminjaman', compact('books'));
    }

    /**
     * Display admin dashboard with loan statistics
     */
    public function adminIndex()
    {
        // Count total loans
        $totalLoans = Loan::count();
        
        // Count active loans
        $activeLoans = Loan::where('status', Loan::STATUS_APPROVED)->count();
        
        // Count pending loans
        $pendingLoans = Loan::where('status', Loan::STATUS_PENDING)->count();
        
        // Count completed loans
        $completedLoans = Loan::where('status', Loan::STATUS_RETURNED)->count();
        
        // Get recent loan activities
        $recentActivities = Loan::with(['user', 'book'])
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();
        
        // Get overdue loans
        $today = Carbon::today();
        $overdueLoans = Loan::with(['user', 'book'])
            ->where('status', Loan::STATUS_APPROVED)
            ->where('tanggal_kembali', '<', $today)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalLoans', 
            'activeLoans', 
            'pendingLoans', 
            'completedLoans',
            'recentActivities',
            'overdueLoans'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'tanggal_kembali' => 'nullable|date|after:today',
        ]);
        
        // Check if the book is available
        $book = Book::findOrFail($request->book_id);
        if ($book->status !== Book::STATUS_TERSEDIA) {
            return back()->with('error', 'Buku tidak tersedia untuk dipinjam');
        }
        
        // Set default return date to 7 days from now if not provided
        $returnDate = $request->tanggal_kembali ?? Carbon::now()->addDays(7)->format('Y-m-d');
        
        // Create a new loan record
        $loan = new Loan();
        $loan->user_id = auth()->id();
        $loan->book_id = $request->book_id;
        $loan->tanggal_pinjam = Carbon::now()->format('Y-m-d');
        $loan->tanggal_kembali = $returnDate;
        $loan->status = Loan::STATUS_PENDING;
        $loan->keterangan = $request->keterangan ?? null;
        $loan->save();
        
        // Redirect to success page
        return redirect()->route('peminjaman.sukses');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Display admin peminjaman page
     */
    public function adminPeminjaman()
    {
        // Get pending loans
        $pendingLoans = Loan::with(['user', 'book'])
            ->where('status', Loan::STATUS_PENDING)
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Get active loans
        $activeLoans = Loan::with(['user', 'book'])
            ->where('status', Loan::STATUS_APPROVED)
            ->orderBy('tanggal_kembali', 'asc')
            ->get();
        
        return view('admin.peminjaman', compact('pendingLoans', 'activeLoans'));
    }

    /**
     * Approve a loan request
     */
    public function approve(string $id)
    {
        $loan = Loan::findOrFail($id);
        $loan->status = Loan::STATUS_APPROVED;
        $loan->save();
        
        // Update book status
        $book = Book::findOrFail($loan->book_id);
        $book->status = Book::STATUS_DIPINJAM;
        $book->save();
        
        return back()->with('peminjaman_action', 'Peminjaman telah disetujui');
    }

    /**
     * Reject a loan request
     */
    public function reject(string $id)
    {
        $loan = Loan::findOrFail($id);
        $loan->status = Loan::STATUS_REJECTED;
        $loan->save();
        
        return back()->with('peminjaman_action', 'Peminjaman telah ditolak');
    }

    /**
     * Return a borrowed book
     */
    public function return(string $id)
    {
        $loan = Loan::findOrFail($id);
        $loan->status = Loan::STATUS_RETURNED;
        $loan->tanggal_pengembalian = Carbon::now()->format('Y-m-d');
        $loan->save();
        
        // Update book status
        $book = Book::findOrFail($loan->book_id);
        $book->status = Book::STATUS_TERSEDIA;
        $book->save();
        
        return back()->with('peminjaman_action', 'Buku telah dikembalikan');
    }

    /**
     * Display admin pengembalian page
     */
    public function adminPengembalian()
    {
        $returnedLoans = Loan::with(['user', 'book'])
            ->where('status', Loan::STATUS_RETURNED)
            ->orderBy('updated_at', 'desc')
            ->get();
        
        return view('admin.pengembalian', compact('returnedLoans'));
    }

    /**
     * Display admin riwayat page
     */
    public function adminRiwayat()
    {
        $allLoans = Loan::with(['user', 'book'])
            ->orderBy('updated_at', 'desc')
            ->get();
        
        return view('admin.riwayat', compact('allLoans'));
    }

    /**
     * Display user's loan history
     */
    public function userHistory()
    {
        $loans = Loan::with('book')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('siswa.riwayat', compact('loans'));
    }

    /**
     * Show success page after loan request
     */
    public function success()
    {
        return view('siswa.peminjaman_sukses')->with('success', 'Permintaan peminjaman buku berhasil diajukan. Silahkan tunggu persetujuan admin.');
    }

    /**
     * Process a direct book borrow request
     */
    public function directBorrow(string $id)
    {
        // Check if the book is available
        $book = Book::findOrFail($id);
        if ($book->status !== Book::STATUS_TERSEDIA) {
            return back()->with('error', 'Buku tidak tersedia untuk dipinjam');
        }
        
        // Set default return date to 7 days from now
        $returnDate = Carbon::now()->addDays(7)->format('Y-m-d');
        
        // Create a new loan record
        $loan = new Loan();
        $loan->user_id = auth()->id();
        $loan->book_id = $id;
        $loan->tanggal_pinjam = Carbon::now()->format('Y-m-d');
        $loan->tanggal_kembali = $returnDate;
        $loan->status = Loan::STATUS_PENDING;
        $loan->save();
        
        // Redirect to success page
        return redirect()->route('peminjaman.sukses')->with('success', 'Permintaan peminjaman buku berhasil diajukan. Silahkan tunggu persetujuan admin.');
    }
}
