<?php

// app/Models/Kategori.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $primaryKey = 'id_kategori';
    public $incrementing = false;
    protected $fillable = ['id_kategori', 'ket_kategori'];
}