<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $fillable = [
        'customer_id', 'opened_by', 'closed_by',
        'status', 'closure_type',
        'total_amount', 'amount_paid', 'balance_due',
        'notes', 'closed_at',
    ];

    protected $casts = ['closed_at' => 'datetime'];

    public function orders()   { return $this->hasMany(Order::class); }
    public function customer() { return $this->belongsTo(Customer::class); }
    public function openedBy() { return $this->belongsTo(User::class, 'opened_by'); }
    public function closedBy() { return $this->belongsTo(User::class, 'closed_by'); }

    public function recalculate(): void
    {
        $this->total_amount = $this->orders()
            ->where('status', '!=', 'voided')
            ->sum('subtotal');

        $this->balance_due = max(0, $this->total_amount - $this->amount_paid);

        $this->status = match(true) {
            $this->balance_due <= 0  => 'settled',
            $this->amount_paid > 0   => 'partially_paid',
            default                  => 'open',
        };

        if ($this->status === 'settled') {
            $this->closure_type = 'settled';
            $this->closed_by    = auth()->id();
            $this->closed_at    = now();
        }

        $this->save();
    }
}