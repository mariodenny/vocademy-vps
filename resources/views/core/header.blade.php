<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Vocademy.id</title>
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"> --}}
    
    @vite(['resources/js/app.js'])
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-light border-bottom py-3">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand d-flex align-items-center" href="{{ route('dashboard') }}">
                <img src="{{ asset('images/newlogovoc.png') }}" alt="Vocademy Logo" width="100" class="me-2">
                <span class="fw-bold">Vocademy</span>
            </a>

            <!-- Category and Search -->
            <div class="d-flex flex-grow-1 mx-3 align-items-center">
                <a href="#" class="me-4 text-dark fw-semibold text-decoration-none">Categories</a>
                <a href="/blog" class="me-4 text-dark fw-semibold text-decoration-none">Our Blogs</a>
                <form class="d-flex flex-grow-1" role="search" action="{{ route('search-result') }}" method="GET">
                    <div class="input-group">
                        <input type="text" name="query" class="form-control rounded-start-pill"
                            placeholder="Search course">
                        <button class="btn btn-outline-secondary rounded-end-pill" type="submit">
                            <i class="bi bi-search"></i> {{-- Bootstrap Icon --}}
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right Side: Teach, Wishlist, Notification, Profile -->
            <div class="d-flex align-items-center">
                @if ($user?->profile && $user?->profile->role_id == 2)
                    <a href="#" class="me-4 text-dark fw-semibold text-decoration-none">
                        Teach on Vocademy
                    </a>
                @endif

                <a href="#" class="me-3 text-dark"><i class="bi bi-heart fs-5"></i></a>
                <a href="#" class="me-3 text-dark"><i class="bi bi-bell fs-5"></i></a>
                @php
                    $initial =
                        $user->profile && $user->profile->first_name
                            ? strtoupper(substr($user->profile->first_name, 0, 1))
                            : 'J';
                @endphp

                <a href="/edit-profile">
                    <div class="rounded-circle bg-secondary d-flex justify-content-center align-items-center text-white"
                        style="width: 35px; height: 35px;">{{ $initial }}
                    </div>
                </a>
            </div>
        </div>
    </nav>
    @vite(['resources/js/app.js'])
</body>

</html>
