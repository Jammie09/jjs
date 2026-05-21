<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StockLog extends Model
{
    protected $fillable = [
        'inventory_item_id', 'user_id', 'action',
        'quantity_before', 'quantity_change', 'quantity_after',
        'reference_type', 'reference_id', 'notes',
    ];

    public function item() { return $this->belongsTo(InventoryItem::class, 'inventory_item_id'); }
}