<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

class BlogHOAController extends Controller
{
    /**
     * Muestra todos los posts con sus comentarios y autores usando eager loading
     */
    public function index()
    {
        // Carga ansiosa (eager loading) para evitar el problema N+1
        $posts = Post::with(['user', 'comments.user'])
            ->latest()
            ->paginate(10);

        return view('blog.index_hoa', compact('posts'));
    }

    /**
     * Muestra un post específico con sus comentarios y autores
     */
    public function show($id)
    {
        // Carga ansiosa para un post específico
        $post = Post::with(['user', 'comments.user'])
            ->findOrFail($id);

        return view('blog.show', compact('post'));
    }

    /**
     * Muestra todos los posts de un usuario específico
     */
    public function userPosts($userId)
    {
        $posts = Post::with(['user', 'comments.user'])
            ->where('user_id', $userId)
            ->latest()
            ->paginate(10);

        return view('blog.user_posts', compact('posts'));
    }
}
