@extends('layouts.app')

@section('title', 'Blog - Todos los Posts')

@section('content')
<h2>Todos los Posts del Blog</h2>

@if($posts->count() > 0)
    @foreach($posts as $post)
    <div style="border: 1px solid #ccc; padding: 15px; margin-bottom: 20px;">
        <h3><a href="{{ route('blog.show', $post->id) }}">{{ $post->title }}</a></h3>
        
        <p>
            <strong>Autor:</strong> 
            <a href="{{ route('blog.user.posts', $post->user->id) }}">
                {{ $post->user->name }}
            </a>
            | <strong>Fecha:</strong> {{ $post->created_at->format('d/m/Y H:i') }}
        </p>
        
        <p>{{ Str::limit($post->content, 200) }}</p>
        
        <p><strong>Comentarios ({{ $post->comments->count() }}):</strong></p>
        @if($post->comments->count() > 0)
            <ul>
            @foreach($post->comments->take(3) as $comment)
                <li><strong>{{ $comment->user->name }}:</strong> {{ Str::limit($comment->content, 100) }}</li>
            @endforeach
            </ul>
            @if($post->comments->count() > 3)
                <p><a href="{{ route('blog.show', $post->id) }}">Ver todos los comentarios</a></p>
            @endif
        @else
            <p><em>No hay comentarios</em></p>
        @endif
    </div>
    @endforeach
    
    <div>
        @if (!$posts->onFirstPage())
            <a href="{{ $posts->previousPageUrl() }}">« Anterior</a>
        @endif
        
        <span>Página {{ $posts->currentPage() }} de {{ $posts->lastPage() }}</span>
        
        @if ($posts->hasMorePages())
            <a href="{{ $posts->nextPageUrl() }}">Siguiente »</a>
        @endif
    </div>
@else
    <p>No hay posts disponibles.</p>
@endif
@endsection
