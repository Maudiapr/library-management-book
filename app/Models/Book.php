<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Book extends Model
{
    use SoftDeletes;

    protected $table = 'books';

    protected $primaryKey = 'id_book';

    protected $fillable = [
        'id_category',
        'id_publisher',
        'title',
        'isbn',
        'publication_year',
        'stock',
        'description',
        'cover_path',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            Category::class,
            'id_category',
            'id_category'
        );
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(
            Publisher::class,
            'id_publisher',
            'id_publisher'
        );
    }

    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(
            Author::class,
            'author_books',
            'id_book',
            'id_author'
        )->withTimestamps();
    }
}