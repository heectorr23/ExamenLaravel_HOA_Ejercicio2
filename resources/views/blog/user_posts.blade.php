@extends('layouts.app')

@section('title', 'Posts del Usuario')

@section('content')
<p><a href="{{ route('blog.index') }}">← Volver al Blog</a></p>

@if($posts->count() > 0)
<h2>Posts de {{ $posts->first()->user->name }}</h2>
<p>{{ $posts->first()->user->email }} | Total: {{ $posts->total() }} posts</p>

@foreach($posts as $post)
<div style="border: 1px solid #ccc; padding: 15px; margin-bottom: 15px;">
    <h3><a href="{{ route('blog.show', $post->id) }}">{{ $post->title }}</a></h3>
    <p>{{ $post->created_at->format('d/m/Y H:i') }}</p>
    <p>{{ Str::limit($post->content, 200) }}</p>
    <p>{{ $post->comments->count() }} comentarios</p>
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
<p>Este usuario no tiene posts.</p>
@endif
@endsection
