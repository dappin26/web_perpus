<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'judul',
        'pengarang',
        'penerbit',
        'foto',
        'sinopsis',
        'status',
        'kategori',  // Added kategori field
        'genre',     // Added genre field
        'tahun_terbit', // Added tahun_terbit field
        'isbn',      // Added ISBN field
    ];

    // Constants for book status
    public const STATUS_TERSEDIA = 'tersedia';
    public const STATUS_DIPINJAM = 'dipinjam';

    // Helper methods for status
    public function isAvailable()
    {
        return $this->status === self::STATUS_TERSEDIA;
    }

    public function isBorrowed()
    {
        return $this->status === self::STATUS_DIPINJAM;
    }

    /**
     * Get all loans for this book
     */
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
