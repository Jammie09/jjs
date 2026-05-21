<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class RestaurantTable extends Model
{
    protected $fillable = ['table_number', 'section', 'capacity', 'status'];

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }

    public function openBill()
    {
        return $this->hasOne(Bill::class)->where('status', 'open');
    }
}