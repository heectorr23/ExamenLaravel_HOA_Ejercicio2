<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;

    protected $table = 'posts_hoa';

    protected $fillable = [
        'user_id',
        'title',
        'content',
    ];

    /**
     * Relación: Un post pertenece a un usuario
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación: Un post tiene muchos comentarios
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
