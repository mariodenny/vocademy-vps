<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <header>
        @include('core.header')
    </header>

    <main>
        <div class="container py-5">

            {{-- Header --}}
            <div class="bg-dark text-white p-4 rounded d-flex justify-content-between align-items-center">
                <div>
                    <h5>Instructor</h5>
                    <h2 class="fw-bold">Denny Mario Teguh</h2>
                    <p>Denny Mario Teguh</p>
                </div>
                <div class="bg-white text-center p-3 rounded shadow" style="width: 220px;">
                    <div class="mb-3">
                        <img src="https://via.placeholder.com/100" class="rounded-circle mb-2" alt="Profile">
                    </div>
                    <button class="btn btn-warning w-100 mb-3">Send Message</button>
                    <div class="d-flex justify-content-around">
                        <a href="#" class="btn btn-outline-secondary btn-sm"><i class="bi bi-link-45deg"></i></a>
                        <a href="#" class="btn btn-outline-secondary btn-sm"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-outline-secondary btn-sm"><i class="bi bi-youtube"></i></a>
                        <a href="#" class="btn btn-outline-secondary btn-sm"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
            </div>

            {{-- About Me --}}
            <div class="my-5">
                <h4 class="fw-bold">About Me</h4>
                <p>Hi, this is vocademy user</p>
            </div>

            {{-- My Courses --}}
            <div class="my-5">
                <h4 class="fw-bold mb-4">My Courses</h4>
                <div class="row g-4">
                    @for ($i = 0; $i < 6; $i++)
                        <div class="col-6 col-md-4">
                            <div class="bg-secondary bg-opacity-25 rounded" style="height: 150px;"></div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </main>

    <footer>
        @include('core.footer')
    </footer>
</body>

</html>
