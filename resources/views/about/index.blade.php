<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giới Thiệu - KFC</title>
    <link rel="stylesheet" href="{{ asset('css/about/about.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    
    <style>
        /* CSS tuỳ chỉnh thêm để giao diện chuẩn thương hiệu KFC */
        :root {
            --kfc-red: #E4002B;
        }
        body {
            background-color: #f8f9fa; /* Màu nền xám nhạt giúp nổi bật nội dung */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .text-kfc {
            color: var(--kfc-red) !important;
        }
        .btn-kfc {
            background-color: var(--kfc-red);
            color: white;
            transition: all 0.3s ease;
        }
        .btn-kfc:hover {
            background-color: #c40024;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(228, 0, 43, 0.3);
        }
        .about-image {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 1rem;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .nav-link {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.95rem;
        }
        .nav-link:hover {
            color: var(--kfc-red) !important;
        }
        .footer-social img {
            width: 35px;
            transition: transform 0.3s;
        }
        .footer-social img:hover {
            transform: scale(1.1);
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/kfclogo.png') }}" alt="KFC" height="40">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item px-2"><a class="nav-link" href="{{ route('news.index') }}">Tin tức</a></li>
                    <li class="nav-item px-2"><a class="nav-link text-kfc" href="{{ route('about.index') }}">Về chúng tôi</a></li>
                    <li class="nav-item px-2"><a class="nav-link" href="{{ route('recruitments.index') }}">Tuyển dụng</a></li>
                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                        <a href="{{ route('login') }}" class="btn btn-outline-danger rounded-pill px-4 fw-bold">Quản lý</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h1 class="fw-bold text-uppercase text-kfc">Câu Chuyện Của Chúng Tôi</h1>
                <p class="text-muted fs-5">Hành trình mang đến hương vị Gà Rán trứ danh</p>
                <hr class="w-25 mx-auto" style="border-top: 3px solid #E4002B; opacity: 1;">
            </div>

            @foreach($aboutSections as $index => $about)
                <div class="row align-items-center mb-5 {{ $index % 2 == 0 ? '' : 'flex-row-reverse' }}">
                    <div class="col-md-6 mb-4 mb-md-0 text-center">
                        <img src="{{ asset('storage/' . $about->image) }}" class="about-image" alt="{{ $about->title }}">
                    </div>
                    
                    <div class="col-md-6 px-lg-5">
                        <h2 class="fw-bold mb-3">{{ $about->title }}</h2>
                        <p class="text-muted lh-lg" style="font-size: 1.1rem;">
                            {{ Str::limit($about->content, 150, '...') }}
                        </p>
                        <a href="{{ route('about.show', $about->id) }}" class="btn btn-kfc rounded-pill px-4 py-2 mt-3 fw-bold">
                            XEM CHI TIẾT &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <footer class="bg-dark text-white py-4 mt-auto">
        <div class="container">
            <div class="row align-items-center text-center text-md-start">
                
                <div class="col-md-4 mb-3 mb-md-0">
                    <p class="mb-0 text-secondary">&copy; 2025 KFC. All rights reserved.</p>
                </div>

                <div class="col-md-4 mb-3 mb-md-0 text-center footer-social">
                    <a href="https://www.facebook.com/KFCVietnam/" class="mx-2 text-decoration-none">
                        <img src="{{ asset('images/icons8-facebook-50.png') }}" alt="Facebook">
                    </a>
                    <a href="https://www.youtube.com/KFC" class="mx-2 text-decoration-none">
                        <img src="{{ asset('images/icons8-youtube-50.png') }}" alt="YouTube">
                    </a>
                    <a href="https://www.instagram.com/kfc/" class="mx-2 text-decoration-none">
                        <img src="{{ asset('images/icons8-instagram-50.png') }}" alt="Instagram">
                    </a>
                </div>

                <div class="col-md-4 text-md-end text-secondary">
                    <span>&#9993; customerservice@KFC.com</span>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>