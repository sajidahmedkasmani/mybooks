<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    protected $table = 'book';
    // protected $fillable = ['title', 'slug', 'dob', 'designation'];
    protected $guarded = [];

    function author() {
        return $this->belongsTo(Author::class, 'author_id');
    }

    function category() {
        return $this->belongsTo(Category::class, 'category_id');
    }

    function related_books() {
        return $this->hasMany(Book::class, 'category_id');
    }
}
