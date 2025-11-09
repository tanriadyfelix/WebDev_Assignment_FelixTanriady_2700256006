@extends('layouts.master')

@section('content')
<div class="container mt-5">
    
    <h1 class="mb-4">Kategori: {{ $category->name }}</h1>
    <hr>
    
    @if ($posts->count())
        {{-- Tampilkan daftar artikel jika ada --}}
        <div class="row">
            @foreach ($posts as $post)
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            {{-- Judul --}}
                            <h5 class="card-title">
                                <a href="{{ route('post.show', $post->slug) }}" class="text-decoration-none text-dark">
                                    {{ $post->title }}
                                </a>
                            </h5>
                            
                            {{-- Meta Info --}}
                            <p class="card-text text-muted small">
                                Diposting pada {{ \Carbon\Carbon::parse($post->published_at)->format('d M Y') }} oleh: 
                                <a href="{{ route('writer.detail', $post->writer->slug) }}" class="text-decoration-none">{{ $post->writer->name }}</a>
                            </p>
                            
                            {{-- Ringkasan --}}
                            <p class="card-text">{{ $post->excerpt }}</p>
                            
                            {{-- Read More Button --}}
                            <a href="{{ route('post.show', $post->slug) }}" class="btn btn-primary btn-sm mt-3">Read More...</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        {{-- Tampilkan pesan jika tidak ada artikel --}}
        <div class="alert alert-warning">
            Maaf, belum ada artikel yang dipublikasikan di kategori **{{ $category->name }}**.
        </div>
    @endif

</div>

@endsection