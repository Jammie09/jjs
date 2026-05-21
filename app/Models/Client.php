<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = ['name', 'phone', 'id_number', 'credit_status', 'outstanding_balance', 'notes'];

    public function bills() { return $this->hasMany(Bill::class); }
}