<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnBook extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'loan_id',
        'tanggal_pengembalian',
        'kondisi',
        'denda',
        'keterangan',
    ];

    /**
     * Get the loan associated with this return
     */
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
