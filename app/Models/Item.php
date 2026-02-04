<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
public function bids()
{
    return $this->hasMany(Bid::class);
}
   //
}
