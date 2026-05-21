<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class InventoryCategory extends Model
{
    protected $fillable = ['name', 'type', 'icon', 'is_active'];

    public function items()
    {
        return $this->hasMany(InventoryItem::class);
    }
}