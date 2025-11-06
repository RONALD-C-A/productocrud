<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    // app/Models/Producto.php
    protected $fillable = ['nombre', 'precio', 'stock'];
}
