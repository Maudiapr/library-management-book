<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Publisher extends Model
{
    protected $table = 'publishers';

    protected $primaryKey = 'id_publisher';

    protected $fillable = [
        'name',
    ];

    public function books(): HasMany
    {
        return $this->hasMany(
            Book::class,
            'id_publisher',
            'id_publisher'
        );
    }
}