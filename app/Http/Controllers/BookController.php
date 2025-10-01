<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::all();
        return view('admin.katalog', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.create-book');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required',
            'pengarang' => 'required',
            'penerbit' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'sinopsis' => 'required',
            'kategori' => 'nullable',
            'genre' => 'nullable',
            'tahun_terbit' => 'nullable|digits:4',
            'isbn' => 'nullable',
        ]);

        // Handle image upload
        if ($request->hasFile('foto')) {
            $image = $request->file('foto');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/books'), $imageName);
            $validated['foto'] = '/images/books/' . $imageName;
        } else {
            $validated['foto'] = '/images/books/default.jpg';
        }
        
        // Set default status to tersedia
        $validated['status'] = Book::STATUS_TERSEDIA;
        
        Book::create($validated);
        return redirect()->route('admin.katalog')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $buku = Book::findOrFail($id);
        return view('buku-detail', compact('buku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        return view('admin.edit-book', compact('book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'judul' => 'required',
            'pengarang' => 'required',
            'penerbit' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'sinopsis' => 'required',
            'status' => 'required|in:tersedia,dipinjam',
            'kategori' => 'nullable',
            'genre' => 'nullable',
            'tahun_terbit' => 'nullable|digits:4',
            'isbn' => 'nullable',
        ]);
        
        $book = Book::findOrFail($id);
        
        // Handle image upload
        if ($request->hasFile('foto')) {
            $image = $request->file('foto');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/books'), $imageName);
            $validated['foto'] = '/images/books/' . $imageName;
        } else {
            // Keep existing photo if no new one is uploaded
            unset($validated['foto']);
        }
        
        $book->update($validated);
        
        return redirect()->route('admin.katalog')->with('success', 'Buku berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        
        // Check if book has active loans
        $activeLoans = $book->loans()->whereIn('status', ['pending', 'approved'])->count();
        if ($activeLoans > 0) {
            return back()->with('error', 'Buku tidak dapat dihapus karena sedang dipinjam atau ada permintaan peminjaman yang pending');
        }
        
        // Delete the book
        $book->delete();
        return redirect()->route('admin.katalog')->with('success', 'Buku berhasil dihapus!');
    }

    public function dashboard()
    {
        $books = Book::all();
        return view('admin.dashboard', compact('books'));
    }

    public function katalog(Request $request)
    {
        $query = Book::query();
        
        // Apply filters if any
        if ($request->filled('judul')) {
            $query->where('judul', 'like', '%' . $request->judul . '%');
        }
        
        if ($request->filled('pengarang')) {
            $query->where('pengarang', 'like', '%' . $request->pengarang . '%');
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        
        if ($request->filled('genre')) {
            $query->where('genre', 'like', '%' . $request->genre . '%');
        }
        
        // Get paginated results
        $books = $query->paginate(15)->withQueryString();
        
        // Get all categories and genres for filter dropdowns
        $categories = Book::select('kategori')->distinct()->whereNotNull('kategori')->pluck('kategori');
        $genres = Book::select('genre')->distinct()->whereNotNull('genre')->pluck('genre');
        
        return view('katalog-buku', compact('books', 'categories', 'genres'));
    }
    
    public function adminKatalog(Request $request)
    {
        $query = Book::query();
        
        // Apply filters if any
        if ($request->filled('judul')) {
            $query->where('judul', 'like', '%' . $request->judul . '%');
        }
        
        if ($request->filled('pengarang')) {
            $query->where('pengarang', 'like', '%' . $request->pengarang . '%');
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        
        if ($request->filled('genre')) {
            $query->where('genre', 'like', '%' . $request->genre . '%');
        }
        
        // Get paginated results with query string preserved for pagination links
        $books = $query->paginate(15)->withQueryString();
        
        // Get all categories and genres for filter dropdowns
        $categories = Book::select('kategori')->distinct()->whereNotNull('kategori')->pluck('kategori');
        $genres = Book::select('genre')->distinct()->whereNotNull('genre')->pluck('genre');
        
        return view('admin.katalog', compact('books', 'categories', 'genres'));
    }
}
