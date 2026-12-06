<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    /**
     * Atribut post yang boleh diisi melalui mass assignment.
     */
    protected $fillable = [
        'title', 'content'
    ];
}