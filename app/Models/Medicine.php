<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $fillable = [
        'name','generic_name','category','manufacturer',
        'price','stock_quantity','minimum_stock','expiry_date','unit'
    ];
}