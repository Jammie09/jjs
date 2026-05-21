<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $fillable = [
        'restaurant_table_id', 'client_id', 'opened_by', 'closed_by',
        'status', 'closure_type', 'total_amount',
        'amount_paid', 'balance_due', 'notes', 'closed_at',
    ];

    protected $casts = ['closed_at' => 'datetime'];

    public function orders()     { return $this->hasMany(Order::class); }
    public function table()      { return $this->belongsTo(RestaurantTable::class, 'restaurant_table_id'); }
    public function client()     { return $this->belongsTo(Client::class); }
    public function openedBy()   { return $this->belongsTo(User::class, 'opened_by'); }

    public function recalculate(): void
    {
        $this->total_amount = $this->orders()
            ->where('status', '!=', 'voided')
            ->sum('subtotal');
        $this->balance_due  = max(0, $this->total_amount - $this->amount_paid);
        $this->status = match(true) {
            $this->balance_due <= 0             => 'settled',
            $this->amount_paid > 0              => 'partially_paid',
            default                             => 'open',
        };
        $this->save();
    }
}