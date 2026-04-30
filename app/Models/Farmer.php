<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Farmer extends Model
{
    use HasFactory;

    protected $fillable = [
        'identifier',
        'firstname',
        'lastname',
        'phone',
        'credit_limit',
    ];

    /**
     * Un fermier peut avoir plusieurs transactions.
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Un fermier peut avoir plusieurs dettes liées à ses achats à crédit.
     */
    public function debts()
    {
        return $this->hasMany(Debt::class);
    }

    /**
     * Calcule le montant total des dettes non payées (Utile pour le contrôle du plafond).
     */
    public function getTotalOutstandingAttribute()
    {
        return $this->debts()->where('is_paid', false)->sum('remaining_amount');
    }

    /**
     * Vérifie si le fermier peut encore prendre un crédit de $amount.
     */
    public function canAfford($amount)
    {
        return ($this->total_outstanding + $amount) <= $this->credit_limit;
    }
}