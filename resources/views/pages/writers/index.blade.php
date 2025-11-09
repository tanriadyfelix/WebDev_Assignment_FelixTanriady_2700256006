@extends('layouts.master') 

@section('content')
<div class="container mt-5">
    
    <h1 class="mb-5">Our Writers:</h1>
    
    <div class="row text-center">
        @foreach ($writers as $writer)
            <div class="col-md-4 mb-4">
                <a href="{{ route('writer.detail', $writer->slug) }}" class="text-decoration-none text-dark">
                    
                    <img src="{{ asset('img/writer-profile-' . $loop->index + 1 . '.jpg') }}" class="rounded-circle mb-3" alt="{{ $writer->name }}" style="width: 150px; height: 150px; object-fit: cover;">
                    
                    {{-- Nama Penulis --}}
                    <h4>{{ $writer->name }}</h4>
                    
                    <p>{{ $writer->speciality }}</p>
                    
                </a>
            </div>
        @endforeach
    </div>

</div>
@endsection