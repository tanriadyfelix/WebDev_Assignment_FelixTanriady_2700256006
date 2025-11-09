@extends('layouts.master')

@section('title', 'Homepage')

@section('content')

<div class="container-fluid mt-5">
    
    {{-- Bagian Hero Image --}}
    
    <div class="row">
        <div class="col-md-6 offset-md-3 mb-5">
            <img src="{{ asset('img/asian-students-classroom.jpg') }}" class="img-fluid" alt="Mahasiswa Belajar">
        </div>
    </div>

    {{-- Looping untuk menampilkan 2 artikel terbaru --}}
    @foreach ($posts as $post)
        <div class="row mb-5">
            <div class="col-md-10 offset-md-1">
                <div class="d-flex align-items-center article-card p-3 border rounded shadow-sm">
                    {{-- Gambar Thumbnail --}}
                    <div class="flex-shrink-0 me-4">
                        <img src="{{ asset('img/post-' . $post->id . '.jpg') }}" class="rounded" alt="{{ $post->title }}" style="width: 150px; height: 100px; object-fit: cover;">
                    </div>
                    {{-- Detail Artikel --}}
                    <div class="flex-grow-1">
                        {{-- Judul dan Info Singkat --}}
                        <h5>
                            <a href="{{ route('post.show', $post->slug) }}" class="text-decoration-none text-dark">
                                {{ $post->title }}
                            </a>
                        </h5>
                        <p class="text-muted small">
                            {{ \Carbon\Carbon::parse($post->published_at)->format('d M Y') }} by: 
                            <a href="{{ route('writer.detail', $post->writer->slug) }}" class="text-decoration-none">{{ $post->writer->name }}</a>
                            | Kategori: {{ $post->category->name }}
                        </p>
                        <p>{{ $post->excerpt }}</p>
                        
                        {{-- Read More Button --}}
                        <a href="{{ route('post.show', $post->slug) }}" class="btn btn-dark btn-sm float-end">Read More...</a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

</div>

@endsection