<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;
    protected $table = 'author';
    // protected $fillable = ['title', 'slug', 'dob', 'designation'];
    protected $guarded = [];

    function author_books() {
        return $this->hasMany(Book::class, 'author_id');
    }
}
