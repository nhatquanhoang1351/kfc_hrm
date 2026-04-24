<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KFC - Trang chủ</title>
    <!-- Sử dụng Google Fonts cho đẹp hơn -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <style>
        /* ===== RESET & BASE ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f9f9f9;
            color: #333;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background-color: #E4002B; /* Mã đỏ KFC */
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5%;
            height: 75px;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(228, 0, 43, 0.3);
        }

        .navbar-brand img {
            height: 50px;
            filter: brightness(0) invert(1); /* Đổi logo thành màu trắng nếu logo gốc màu đỏ/đen */
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover img {
            transform: scale(1.05);
        }

        .nav-menu {
            list-style: none;
            display: flex;
            gap: 30px;
        }

        .nav-menu li a {
            color: #fff;
            font-weight: 500;
            font-size: 15px;
            letter-spacing: 0.5px;
            position: relative;
            padding-bottom: 5px;
            transition: color 0.3s ease;
        }

        .nav-menu li a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: #fff;
            transition: width 0.3s ease;
        }

        .nav-menu li a:hover::after {
            width: 100%;
        }

        /* ===== BANNER ===== */
        .banner {
            width: 100%;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .banner img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        /* ===== CONTAINER & LAYOUT ===== */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 50px 20px;
        }

        .content-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: start;
        }

        /* ===== STORE SECTION ===== */
        .store-section {
            position: relative;
        }

        .store-image {
            width: 100%;
            height: 450px;
            object-fit: cover;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .store-info {
            display: none;
            position: absolute;
            bottom: 20px;
            left: 20px;
            right: 20px;
            background: rgba(228, 0, 43, 0.95);
            color: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            backdrop-filter: blur(5px);
        }

        .store-info.active {
            display: block;
            animation: slideUp 0.5s ease-out forwards;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .store-info h2 {
            font-size: 22px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .store-info p {
            font-size: 14px;
            margin-bottom: 15px;
            opacity: 0.9;
        }

        .store-info a {
            color: #FFD700; /* Vàng金字 */
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 1px;
            transition: letter-spacing 0.3s ease;
        }

        .store-info a:hover {
            letter-spacing: 2px;
        }

        /* ===== NEWS SECTION ===== */
        .news-section {
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .news-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #eee;
            padding-bottom: 15px;
        }

        .news-title {
            color: #E4002B;
            font-size: 24px;
            font-weight: 900;
            position: relative;
            padding-left: 15px;
        }

        .news-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 5px;
            bottom: 5px;
            width: 5px;
            background-color: #E4002B;
            border-radius: 3px;
        }

        .btn-secondary {
            background: transparent;
            color: #E4002B;
            border: 2px solid #E4002B;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: #E4002B;
            color: #fff;
            transform: translateY(-2px);
        }

        .news-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .news-item {
            display: flex;
            gap: 20px;
            padding: 15px;
            border-radius: 12px;
            border: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }

        .news-item:hover {
            border-color: #E4002B;
            box-shadow: 0 5px 15px rgba(228, 0, 43, 0.1);
            transform: translateX(5px);
        }

        .news-image {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 10px;
            flex-shrink: 0;
        }

        .news-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .news-content h5 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 10px;
            line-height: 1.4;
            color: #222;
            transition: color 0.3s ease;
        }

        .news-item:hover .news-content h5 a {
            color: #E4002B;
        }

        .news-content p {
            font-size: 13px;
            color: #999;
            font-weight: 500;
        }

        /* ===== FOOTER ===== */
        .footer {
            background-color: #1a1a1a;
            color: #fff;
            padding: 40px 5%;
            margin-top: auto;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .footer-social {
            display: flex;
            gap: 15px;
        }

        .footer-social img {
            width: 40px;
            height: 40px;
            filter: brightness(0) invert(1);
            opacity: 0.7;
            transition: all 0.3s ease;
            border-radius: 50%;
        }

        .footer-social img:hover {
            opacity: 1;
            transform: scale(1.1);
            background-color: rgba(255,255,255,0.1);
        }

        .footer-copyright {
            font-size: 14px;
            color: #888;
        }

        .footer-contact span {
            color: #ccc;
            font-size: 14px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .content-wrapper {
                grid-template-columns: 1fr;
            }
            .store-image {
                height: 350px;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                height: auto;
                padding: 15px 5%;
                gap: 15px;
            }
            .nav-menu {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }
            .banner img {
                height: 250px;
            }
            .news-item {
                flex-direction: column;
            }
            .news-image {
                width: 100%;
                height: 180px;
            }
            .footer-container {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a class="navbar-brand" href="{{route('home')}}">
            <img src="{{ asset('images/kfclogo.png') }}" alt="KFC">
        </a>
    
        <ul class="nav-menu">
            <li><a href="{{route('news.index')}}">Tin tức</a></li>
            <li><a href="{{ route('about.index') }}">Về chúng tôi</a></li>
            <li><a href="{{ route('recruitments.index') }}">Tuyển dụng</a></li>
            <li><a href="{{route('login')}}">Quản lý</a></li>
        </ul>
    </nav>
    
    <div class="container">
        <!-- Banner -->
        <div class="banner">
            <img src="{{ asset('images/logo-kfc.jpg') }}" alt="Banner KFC">
        </div>

        <div class="content-wrapper">
            <!-- Quán mới -->
            <div class="store-section">
                <img src="{{ asset('images/KFC-tai-viet-nam.jpg') }}" alt="Quán Mới" class="store-image">
                
                @foreach ($locations as $index => $location)
                    <div class="store-info" data-index="{{ $index }}">
                        <h2>{{ $location->name }}</h2>
                        <p>{{ $location->address }}</p>
                        <a href="{{ $location->google_map_link }}" target="_blank">TÌM ĐƯỜNG &rarr;</a>
                    </div>
                @endforeach
            </div>
            
            <!-- Tin mới nhất -->
            <div class="news-section">
                <div class="news-header">
                    <h2 class="news-title">TIN MỚI NHẤT</h2>
                    <a href="{{ route('news.index') }}" class="btn btn-secondary">Xem tất cả --></a>
                </div>
                
                <div class="news-list">
                    @foreach($latestPosts as $post)
                        <div class="news-item">
                            <a href="{{ route('news.show', $post->id) }}">
                                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="news-image">
                            </a>
                            <div class="news-content">
                                <h5>
                                    <a href="{{ route('news.show', $post->id) }}">{{ Str::limit($post->title, 60) }}</a>
                                </h5>
                                <p>{{ \Carbon\Carbon::parse($post->published_at)->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Đã đưa Footer vào trong thẻ Body -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-social">
                <a href="https://www.facebook.com/KFCVietnam/"><img src="{{ asset('images/icons8-facebook-50.png') }}" alt="Facebook"></a>
                <a href="https://www.youtube.com/KFC"><img src="{{ asset('images/icons8-youtube-50.png') }}" alt="YouTube"></a>
                <a href="https://www.instagram.com/kfc/"><img src="{{ asset('images/icons8-instagram-50.png') }}" alt="Instagram"></a>
            </div>

            <p class="footer-copyright">© 2025 KFC Vietnam. All rights reserved.</p>

            <div class="footer-contact">
                <span>✉ customerservice@kfc.com</span>
            </div>
        </div>
    </footer>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const storeInfos = document.querySelectorAll(".store-info");
    let currentIndex = 0;

    function showNextInfo() {
        // Ẩn tất cả các địa chỉ
        storeInfos.forEach(info => {
            info.classList.remove("active");
            // Đợi animation ẩn xong mới display none (nếu cần)
        });

        // Hiện địa chỉ hiện tại
        storeInfos[currentIndex].classList.add("active");

        // Chuyển sang địa chỉ tiếp theo
        currentIndex = (currentIndex + 1) % storeInfos.length;

        // Lặp lại sau 3 giây
        setTimeout(showNextInfo, 3000);
    }

    // Kiểm tra nếu có địa chỉ nào thì bắt đầu hiển thị luân phiên
    if (storeInfos.length > 0) {
        showNextInfo();
    }
});
</script>

</body>
</html>