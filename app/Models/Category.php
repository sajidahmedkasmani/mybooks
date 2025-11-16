<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $table = 'category';
    // protected $fillable = ['title', 'slug', 'dob', 'designation'];
    protected $guarded = [];

    function books() {
        return $this->hasMany(Book::class, 'category_id');
    }
}
