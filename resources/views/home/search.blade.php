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
        <div class="container mt-4">
            <div class="row">
                <div class="col-12">
                    <h2>Results For "{{ $query ?? 'All Courses' }}"</h2>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-3">
                    <!-- Filter Button -->
                    <div class="mb-4">
                        <button class="btn btn-light border d-flex align-items-center" type="button">
                            <i class="bi bi-funnel me-2"></i> Filter
                        </button>
                    </div>

                    <!-- Filter Sections -->
                    <div class="filter-section mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>Ratings</h5>
                            <i class="bi bi-chevron-up"></i>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="rating5">
                            <label class="form-check-label" for="rating5">
                                <span class="text-warning">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star"></i>
                                </span>
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="rating4">
                            <label class="form-check-label" for="rating4">
                                <span class="text-warning">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star"></i>
                                </span>
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="rating3">
                            <label class="form-check-label" for="rating3">
                                <span class="text-warning">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star"></i>
                                    <i class="bi bi-star"></i>
                                </span>
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="rating2">
                            <label class="form-check-label" for="rating2">
                                <span class="text-warning">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star"></i>
                                    <i class="bi bi-star"></i>
                                    <i class="bi bi-star"></i>
                                </span>
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="rating1">
                            <label class="form-check-label" for="rating1">
                                <span class="text-warning">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star"></i>
                                    <i class="bi bi-star"></i>
                                    <i class="bi bi-star"></i>
                                    <i class="bi bi-star"></i>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="filter-section mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>Language</h5>
                            <i class="bi bi-chevron-up"></i>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="english">
                            <label class="form-check-label" for="english">English</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="jawir">
                            <label class="form-check-label" for="jawir">Jawir</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="malay">
                            <label class="form-check-label" for="malay">Malay</label>
                        </div>
                    </div>

                    <div class="filter-section mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>Price</h5>
                            <i class="bi bi-chevron-down"></i>
                        </div>
                    </div>

                    <div class="filter-section mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>Level</h5>
                            <i class="bi bi-chevron-down"></i>
                        </div>
                    </div>

                    <div class="filter-section mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>Duration</h5>
                            <i class="bi bi-chevron-down"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-9">
                    <div class="d-flex justify-content-end mb-3">
                        <span class="me-2 align-self-center">Sort By</span>
                        <div class="dropdown">
                            <button class="btn btn-light border dropdown-toggle" type="button" id="sortDropdown"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Relevance
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="sortDropdown">
                                <li><a class="dropdown-item" href="#">Relevance</a></li>
                                <li><a class="dropdown-item" href="#">Newest</a></li>
                                <li><a class="dropdown-item" href="#">Price: Low to High</a></li>
                                <li><a class="dropdown-item" href="#">Price: High to Low</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="row">
                        @for ($i = 0; $i < 4; $i++)
                            <div class="col-md-6 mb-4">
                                <a href="{{ route('course-detail') }}" class="text-decoration-none text-dark">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="bg-light mb-3" style="height: 150px;"></div>
                                            <h5 class="card-title">Laravel Development</h5>
                                            <p class="card-text text-muted">by Denny Mario Teguh</p>
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="text-warning me-2">
                                                    <i class="bi bi-star-fill"></i>
                                                    <i class="bi bi-star-fill"></i>
                                                    <i class="bi bi-star-fill"></i>
                                                    <i class="bi bi-star-fill"></i>
                                                    <i class="bi bi-star"></i>
                                                </div>
                                                <small class="text-muted">(1200 Ratings)</small>
                                            </div>
                                            <p class="card-text">48 Hours, 500 Lecture, Beginner</p>
                                            <h5 class="card-title">$69.99</h5>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endfor
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        <nav aria-label="Course pagination">
                            <ul class="pagination">
                                <li class="page-item">
                                    <a class="page-link bg-warning text-dark" href="#" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                <li class="page-item">
                                    <a class="page-link bg-warning text-dark" href="#" aria-label="Next">
                                        <span aria-hidden="true">&raquo;</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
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
