<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'inventory_item_id', 'quantity', 'unit_price', 'subtotal'];

    public function item() { return $this->belongsTo(InventoryItem::class, 'inventory_item_id'); }
}