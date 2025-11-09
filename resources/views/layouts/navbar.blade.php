<nav class="navbar navbar-expand-lg navbar-light bg-light py-3 border-bottom shadow-sm">
    {{-- Menggunakan container-fluid untuk lebar penuh (full-width) dan padding horizontal (px-5) --}}
    <div class="container-fluid px-5"> 
        
        {{-- Logo EduFun (Kiri) --}}
        <a class="navbar-brand" href="{{ route('home') }}">
            {{-- Sesuaikan path jika logo Anda bukan 'logo.png' di folder public/img --}}
            <img src="{{ asset('img/logo.png') }}" alt="EduFun Logo" height="35"> 
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
            aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Menu Items (Kanan) --}}
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            {{-- ms-auto (Margin Start Auto) akan mendorong ul ke paling kanan --}}
            <ul class="navbar-nav ms-auto"> 
                
                {{-- Home --}}
                <li class="nav-item mx-2">
                    <a class="nav-link {{ Route::is('home') ? 'active fw-bold' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                
                {{-- Category (Dropdown) --}}
                <li class="nav-item dropdown mx-2">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownCategory" role="button" 
                       data-bs-toggle="dropdown" aria-expanded="false">
                        Category
                    </a>
                    {{-- Dropdown Menu Items (Contoh NIM Ganjil) --}}
                    <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="navbarDropdownCategory">
                        <li>
                            <a class="dropdown-item" href="{{ route('category', ['category' => 'data-science']) }}">Data Science</a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('category', ['category' => 'network-security']) }}">Network Security</a>
                        </li>
                    </ul>
                </li>
                
                {{-- Writers --}}
                <li class="nav-item mx-2">
                    <a class="nav-link {{ Route::is('writers') ? 'active fw-bold' : '' }}" href="{{ route('writers') }}">Writers</a>
                </li>
                
                {{-- About Us --}}
                <li class="nav-item mx-2">
                    <a class="nav-link {{ Route::is('about') ? 'active fw-bold' : '' }}" href="{{ route('about') }}">About Us</a>
                </li>
                
            </ul>
        </div>
    </div>
</nav>