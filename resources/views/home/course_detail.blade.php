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
        <div class="container py-4">
            <div class="row">
                <!-- Course Info Section -->
                <div class="col-lg-8 bg-light p-4 rounded">
                    <h1 class="fw-bold">{{ $course->title }}</h1>
                    <p class="mb-1">{{ $course->description }}</p>

                    <!-- Rating Stars -->
                    <div class="mb-2">
                        <span class="text-warning">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                        </span>
                        <small class="ms-1">(200 Ratings)</small>
                    </div>

                    <p class="mb-1">Created by {{ $user->username }}</p>
                    <p class="mb-1">48 Hours, 500 Lecture, {{ strtoupper($course->level) }}</p>
                    <p><i class="fas fa-globe me-1"></i> Indonesian</p>

                    <!-- Course Description -->
                    <div class="mt-4">
                        <h4 class="fw-bold">Course Description</h4>
                        <p>{{ $course->description }}</p>
                    </div>

                    <!-- Course Content -->
                    <div class="mt-4">
                        <h4 class="fw-bold">Course Content</h4>
                        <div class="accordion" id="courseContentAccordion">
                            <!-- Laravel Dasar -->
                            <div class="accordion-item border mb-2">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                        <div class="d-flex justify-content-between w-100">
                                            <span>Laravel Dasar</span>
                                        </div>
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne"
                                    data-bs-parent="#courseContentAccordion">
                                    <div class="accordion-body">
                                        <p>20 Lessons | 10 hour</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Laravel Eloquent & ORM -->
                            <div class="accordion-item border mb-2">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        <div class="d-flex justify-content-between w-100">
                                            <span>Laravel Eloquent & ORM</span>
                                        </div>
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                                    data-bs-parent="#courseContentAccordion">
                                    <div class="accordion-body">
                                        <p>40 Lessons | 20 hour</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Laravel RESTful API -->
                            <div class="accordion-item border mb-2">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree" aria-expanded="false"
                                        aria-controls="collapseThree">
                                        <div class="d-flex justify-content-between w-100">
                                            <span>Laravel RESTful API</span>
                                        </div>
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse"
                                    aria-labelledby="headingThree" data-bs-parent="#courseContentAccordion">
                                    <div class="accordion-body">
                                        <p>15 Lessons | 10 hour</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Laravel Redis -->
                            <div class="accordion-item border mb-2">
                                <h2 class="accordion-header" id="headingFour">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFour" aria-expanded="false"
                                        aria-controls="collapseFour">
                                        <div class="d-flex justify-content-between w-100">
                                            <span>Laravel Redis</span>
                                        </div>
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                                    data-bs-parent="#courseContentAccordion">
                                    <div class="accordion-body">
                                        <p>15 Lessons | 8 hour</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Requirements -->
                    <div class="mt-4">
                        <h4 class="fw-bold">Requirements</h4>
                        <ul>
                            <li>Mengerti bahasa pemrograman</li>
                            <li>Mengerti Git</li>
                        </ul>
                    </div>

                    <!-- Related Topics -->
                    <div class="mt-4">
                        <h4 class="fw-bold">Explore Related Topics</h4>
                        <div>
                            <button class="btn btn-outline-dark me-2 mb-2">Laravel</button>
                            <button class="btn btn-outline-dark me-2 mb-2">Web Dev</button>
                            <button class="btn btn-outline-dark me-2 mb-2">Development</button>
                        </div>
                    </div>

                    <!-- Ratings -->
                    <div class="mt-4">
                        <h4 class="fw-bold">Ratings</h4>
                        <div class="d-flex align-items-center mb-3">
                            <h5 class="me-3 mb-0">4.5</h5>
                            <div class="text-warning">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                        </div>

                        <!-- Rating Bars -->
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <div class="text-warning me-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <div class="progress flex-grow-1" style="height: 8px">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: 70%"
                                        aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <span class="ms-2">70%</span>
                            </div>

                            <div class="d-flex align-items-center mb-1">
                                <div class="text-warning me-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                </div>
                                <div class="progress flex-grow-1" style="height: 8px">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: 12%"
                                        aria-valuenow="12" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <span class="ms-2">12%</span>
                            </div>

                            <div class="d-flex align-items-center mb-1">
                                <div class="text-warning me-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                    <i class="far fa-star"></i>
                                </div>
                                <div class="progress flex-grow-1" style="height: 8px">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: 8%"
                                        aria-valuenow="8" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <span class="ms-2">8%</span>
                            </div>

                            <div class="d-flex align-items-center mb-1">
                                <div class="text-warning me-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                    <i class="far fa-star"></i>
                                    <i class="far fa-star"></i>
                                </div>
                                <div class="progress flex-grow-1" style="height: 8px">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: 8%"
                                        aria-valuenow="8" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <span class="ms-2">8%</span>
                            </div>

                            <div class="d-flex align-items-center mb-1">
                                <div class="text-warning me-2">
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                    <i class="far fa-star"></i>
                                    <i class="far fa-star"></i>
                                    <i class="far fa-star"></i>
                                </div>
                                <div class="progress flex-grow-1" style="height: 8px">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: 2%"
                                        aria-valuenow="2" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <span class="ms-2">2%</span>
                            </div>
                        </div>

                        <!-- User Reviews -->
                        <div class="mt-4 border-top pt-3">
                            <div class="row">
                                @for ($i = 0; $i < 1; $i++)
                                    <div class="col-md-4 mb-4">
                                        <div class="d-flex">
                                            <div class="me-2">
                                                <img src="https://images.unsplash.com/photo-1633332755192-727a05c4013d?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8dXNlcnxlbnwwfHwwfHx8MA%3D%3D" 
                                                class="rounded-circle" 
                                                alt="User" 
                                                style="width: 50px; height: 50px; object-fit: cover;">
                                           
                                            </div>
                                            <div>
                                                <p class="mb-0 fw-bold">Jonathan. G</p>
                                                <div class="text-warning">
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                </div>
                                                <p class="mb-0">Very Helpful</p>
                                            </div>
                                        </div>
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Course Purchase Section -->
                <div class="col-lg-4">
                    <div class="card shadow-sm sticky-top">
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <img src="{{ $course->thumbnail_url }}" class="img-fluid mb-3"
                                    alt="Course Preview">
                            </div>
                            <h2 class="fw-bold mb-4">Rp{{ $course->price }},-</h2>
                            <button class="btn btn-primary w-100 mb-2">Add To Cart</button>
                            <button class="btn btn-outline-secondary w-100">Buy Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer>
        @include('core.footer')
    </footer>
</body>

</html>
