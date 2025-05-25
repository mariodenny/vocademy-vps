<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('blog.index') }}" class="text-decoration-none">
                    <i class="fas fa-home me-1"></i>Beranda
                </a>
            </li>
            <li class="breadcrumb-item active">{{ $article['title'] }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Main Article -->
        <div class="col-lg-8">
            <article class="bg-white p-4 rounded-3 shadow-sm">
                <!-- Article Header -->
                <header class="mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge {{ $article['badge_class'] }} me-2">
                            <i class="{{ $article['icon'] }} me-1"></i>{{ $article['category'] }}
                        </span>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>{{ $article['date'] }}
                        </small>
                        <small class="text-muted ms-3">
                            <i class="fas fa-clock me-1"></i>{{ $article['read_time'] }}
                        </small>
                    </div>

                    <h1 class="display-6 fw-bold mb-3">{{ $article['title'] }}</h1>

                    <div class="d-flex align-items-center text-muted mb-4">
                        <div class="me-4">
                            <i class="fas fa-user me-1"></i>EduBlog Team
                        </div>
                        <div class="me-4">
                            <i class="fas fa-eye me-1"></i>1,234 views
                        </div>
                        <div>
                            <i class="fas fa-share me-1"></i>Share
                        </div>
                    </div>
                </header>

                <!-- Article Content -->
                <div class="article-content">
                    {!! $article['content'] !!}
                </div>

                <!-- Tags -->
                <div class="mt-5 pt-4 border-top">
                    <h6 class="fw-bold mb-3">Tags:</h6>
                    <div>
                        @foreach ($article['tags'] as $tag)
                            <span class="badge bg-light text-dark me-2 mb-2 p-2">
                                <i class="fas fa-tag me-1"></i>{{ $tag }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <!-- Share Buttons -->
                <div class="mt-4 pt-4 border-top">
                    <h6 class="fw-bold mb-3">Bagikan Artikel:</h6>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-outline-primary btn-sm">
                            <i class="fab fa-facebook me-1"></i>Facebook
                        </a>
                        <a href="#" class="btn btn-outline-info btn-sm">
                            <i class="fab fa-twitter me-1"></i>Twitter
                        </a>
                        <a href="#" class="btn btn-outline-success btn-sm">
                            <i class="fab fa-whatsapp me-1"></i>WhatsApp
                        </a>
                        <a href="#" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-link me-1"></i>Copy Link
                        </a>
                    </div>
                </div>
            </article>

            <!-- Navigation -->
            <div class="mt-4">
                <div class="row">
                    <div class="col-6">
                        <a href="{{ route('blog.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali ke Beranda
                        </a>
                    </div>
                    <div class="col-6 text-end">
                        <button class="btn btn-outline-primary" onclick="window.scrollTo(0,0)">
                            <i class="fas fa-arrow-up me-1"></i>Kembali ke Atas
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Recent Articles -->
            <div class="bg-white p-4 rounded-3 shadow-sm mb-4">
                <h5 class="fw-bold mb-4">
                    <i class="fas fa-newspaper me-2"></i>Artikel Terbaru
                </h5>

                @foreach ($related_articles as $related)
                    <div class="border-bottom pb-3 mb-3">
                        <h6 class="mb-2">
                            <a href="{{ route('blog.show', $related['slug']) }}"
                                class="text-decoration-none text-dark">
                                {{ $related['title'] }}
                            </a>
                        </h6>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>{{ $related['date'] }}
                        </small>
                    </div>
                @endforeach
            </div>

            <!-- Categories -->
            <div class="bg-white p-4 rounded-3 shadow-sm mb-4">
                <h5 class="fw-bold mb-4">
                    <i class="fas fa-folder me-2"></i>Kategori
                </h5>
                <div class="list-group list-group-flush">
                    <a href="#"
                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 px-0">
                        <span><i class="fas fa-user-graduate me-2"></i>Pendidikan</span>
                        <span class="badge bg-primary rounded-pill">12</span>
                    </a>
                    <a href="#"
                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 px-0">
                        <span><i class="fas fa-trophy me-2"></i>Beasiswa</span>
                        <span class="badge bg-primary rounded-pill">8</span>
                    </a>
                    <a href="#"
                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 px-0">
                        <span><i class="fas fa-flask me-2"></i>Sains</span>
                        <span class="badge bg-primary rounded-pill">5</span>
                    </a>
                    <a href="#"
                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 px-0">
                        <span><i class="fas fa-lightbulb me-2"></i>Tips</span>
                        <span class="badge bg-primary rounded-pill">15</span>
                    </a>
                </div>
            </div>

            <!-- Newsletter -->
            <div class="bg-primary text-white p-4 rounded-3 shadow-sm">
                <h5 class="fw-bold mb-3">
                    <i class="fas fa-envelope me-2"></i>Newsletter
                </h5>
                <p class="mb-3">Dapatkan update artikel terbaru langsung di inbox Anda!</p>
                <div class="mb-3">
                    <input type="email" class="form-control" placeholder="Email Anda">
                </div>
                <button class="btn btn-light w-100">
                    <i class="fas fa-paper-plane me-1"></i>Subscribe
                </button>
            </div>
        </div>
    </div>
</body>

</html>
