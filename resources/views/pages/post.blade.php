@extends('layouts.master') 

@section('title', $post->title)

@section('content')
<div class="container mt-5">
    
    {{-- Header Judul Artikel --}}
    <h1>{{ $post->title }}</h1>
    
    {{-- Meta Info --}}
    <p class="text-muted small mb-4">
        {{ \Carbon\Carbon::parse($post->published_at)->format('d M Y') }} by: 
        <a href="{{ route('writer.detail', $post->writer->slug) }}" class="text-decoration-none">{{ $post->writer->name }}</a>
        | Kategori: <a href="{{ route('category', $post->category->slug) }}" class="text-decoration-none">{{ $post->category->name }}</a>
    </p>

    {{-- gambar --}}
    <div class="row">
        <div class="col-12 mb-5 p-0">
            <img src="{{ asset('img/post-' . $post->id . '.jpg') }}" class="img-fluid rounded shadow-sm w-75 d-block mx-auto" alt="{{ $post->title }}">
        </div>
    </div>
    
    {{-- Konten --}}
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="post-content text-justify">
                {!! $post->body !!} 
            </div>
            
            <hr class="mt-5">
            <a href="{{ url()->previous() }}" class="btn btn-outline-dark float-end mb-2">Back To Previous</a>
            <div class="clearfix"></div>
        </div>
    </div>
    
</div>
@endsection