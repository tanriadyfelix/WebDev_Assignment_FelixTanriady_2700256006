@extends('layouts.master') 

@section('content')
<div class="container mt-5">
    
    {{-- Profil Penulis di Bagian Atas --}}
    <div class="d-flex align-items-center mb-5 p-3 border-bottom">
        
        <img src="{{ asset('img/writer-profile-' . $writer->id . '.jpg') }}" class="rounded-circle me-4" alt="{{ $writer->name }}" style="width: 80px; height: 80px; object-fit: cover;">
        <div>
            <h1>{{ $writer->name }}</h1>
            <p class="lead text-muted">{{ $writer->specialty }}</p>
        </div>
    </div>
    
    <h3 class="mb-4">Artikel yang Ditulis:</h3>

    @if ($posts->count())
        {{-- Looping untuk menampilkan artikel-artikel penulis --}}
        @foreach ($posts as $post)
            <div class="row mb-5">
                <div class="col-md-10 offset-md-1">
                    <div class="d-flex align-items-center article-card p-3 border rounded shadow-sm">
                        
                        {{-- Detail Artikel --}}
                        <div class="flex-grow-1">
                            <h5>
                                <a href="{{ route('post.show', $post->slug) }}" class="text-decoration-none text-dark">
                                    {{ $post->title }}
                                </a>
                            </h5>
                            <p class="text-muted small">
                                {{ \Carbon\Carbon::parse($post->published_at)->format('d M Y') }} | Kategori: {{ $post->category->name }}
                            </p>
                            <p>{{ $post->excerpt }}</p>
                            
                            <a href="{{ route('post.show', $post->slug) }}" class="btn btn-dark btn-sm float-end">Read More...</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="alert alert-info">
            Penulis ini belum mempublikasikan artikel apa pun.
        </div>
    @endif

</div>
@endsection