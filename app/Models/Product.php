<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    use HasFactory;

    static function NewProducts() {
        $sNow = date('Y-m-d H:i:s');
        $sNextWeek = date('Y-m-d H:i:s', strtotime($sNow . ' + 1 week'));

        return Product::where(DB::raw('date_format(updated_at, "%Y-%m-%d")'),
            '>=', date('Y-m-d', strtotime($sNow)))->
            where('updated_at', '<=', date('Y-m-d',strtotime($sNextWeek)))->get();
    }

    static function Offerings() {
        $sNow = date('Y-m-d H:i:s');
        $sNextWeek = date('Y-m-d H:i:s', strtotime($sNow . ' - 1 week'));

        return Product::where(DB::raw('date_format(discountStart_at, "%Y-%m-%d")'),
            '<=', date('Y-m-d', strtotime($sNextWeek)))->
            where('discountEnd_at', '>=', date('Y-m-d',strtotime($sNextWeek)))->get();
    }

    function HasDiscount() {
        $sNow = date('Y-m-d H:i:s');

        if($this->discountPercent != NULL
        && $this->discountEnd_at >= $sNow
        && $this->discountStart_at <= $sNow ){
            return true;}
        else {
            return false;}
    }

    public function Company(){
        return $this->belongsTo(Company::class);
    }
}