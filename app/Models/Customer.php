<?php declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name', 'phone', 'id_number',
        'credit_status', 'outstanding_balance', 'notes',
    ];

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }

    public function openBill()
    {
        return $this->hasOne(Bill::class)->where('status', 'open')->latest();
    }

    public function totalOutstanding(): float
    {
        return (float) $this->bills()
            ->whereIn('status', ['open', 'partially_paid'])
            ->sum('balance_due');
    }
}