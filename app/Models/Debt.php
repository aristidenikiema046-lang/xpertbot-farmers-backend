<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Debt extends Model
{
    use HasFactory;

    protected $fillable = [
        'farmer_id',
        'transaction_id',
        'amount_with_interest',
        'remaining_amount',
        'is_paid',
    ];

    /**
     * La dette appartient à un fermier.
     */
    public function farmer()
    {
        return $this->belongsTo(Farmer::class);
    }

    /**
     * La dette est issue d'une transaction spécifique.
     */
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Scope pour récupérer les dettes non payées par ordre d'ancienneté (Essentiel pour le FIFO).
     */
    public function scopeOldestFirst($query)
    {
        return $query->where('is_paid', false)->orderBy('created_at', 'asc');
    }
}