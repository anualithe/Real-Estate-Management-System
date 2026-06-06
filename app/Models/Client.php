<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'client_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'preferred_property_type',
        'budget',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'budget' => 'decimal:2',
    ];

    /**
     * Get the transactions for the client.
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'client_id', 'client_id');
    }

    /**
     * Get the formatted budget attribute.
     */
    public function getFormattedBudgetAttribute(): string
    {
        if ($this->budget) {
            return 'RWF ' . number_format($this->budget, 0, '.', ',');
        }
        return 'N/A';
    }
}
