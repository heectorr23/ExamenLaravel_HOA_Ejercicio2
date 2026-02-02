@extends('layouts.app')

@section('title', $post->title)

@section('content')
<p><a href="{{ route('blog.index') }}">← Volver al Blog</a></p>

<h2>{{ $post->title }}</h2>

<p>
    <strong>Autor:</strong> 
    <a href="{{ route('blog.user.posts', $post->user->id) }}">
        {{ $post->user->name }}
    </a>
    ({{ $post->user->email }})
    <br>
    <strong>Publicado:</strong> {{ $post->created_at->format('d/m/Y H:i') }}
</p>

<p>{{ $post->content }}</p>

<hr>

<h3>Comentarios ({{ $post->comments->count() }})</h3>

@if($post->comments->count() > 0)
    <ul>
    @foreach($post->comments as $comment)
        <li>
            <strong>{{ $comment->user->name }}</strong> ({{ $comment->created_at->format('d/m/Y H:i') }})
            <br>
            {{ $comment->content }}
        </li>
    @endforeach
    </ul>
@else
    <p><em>No hay comentarios para este post.</em></p>
@endif
@endsection
