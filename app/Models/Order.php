<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['bill_id', 'user_id', 'status', 'subtotal', 'notes'];

    public function bill()      { return $this->belongsTo(Bill::class); }
    public function items()     { return $this->hasMany(OrderItem::class); }
    public function user()      { return $this->belongsTo(User::class, 'user_id'); }
    public function bartender() { return $this->belongsTo(User::class, 'user_id'); }
}