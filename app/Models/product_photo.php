<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class product_photo extends Model
{
    protected $table = 'product_photo';
    protected $fillable = ['imgesPath', 'product_id'];

    use HasFactory;
}
