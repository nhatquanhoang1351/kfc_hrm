<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quản lý nhân sự quán KFC')</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Boxicons for Icons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <style>
        :root {
            --kfc-red: #E4002B;
            --kfc-dark: #1a1a1a;
            --bg-main: #f4f6f9;
            --card-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-main);
            color: var(--kfc-dark);
            min-height: 100vh;
        }

        /* --- TOP NAVBAR --- */
        .top-nav {
            background: #fff;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--kfc-dark);
        }
        .nav-logo img { height: 40px; }
        .nav-logo span { font-weight: 700; font-size: 1.2rem; }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            text-align: right;
        }
        .user-info .name { font-weight: 600; font-size: 0.95rem; color: var(--kfc-dark); }
        .user-info .role-badge {
            display: inline-block;
            padding: 2px 10px;
            background: rgba(228, 0, 43, 0.1);
            color: var(--kfc-red);
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: 20px;
            margin-top: 2px;
            text-transform: uppercase;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            background-color: var(--kfc-red);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
        }

        .btn-logout {
            background: transparent;
            border: 1px solid #ddd;
            padding: 8px 16px;
            border-radius: 8px;
            color: #666;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .btn-logout:hover {
            border-color: var(--kfc-red);
            color: var(--kfc-red);
            background: rgba(228, 0, 43, 0.05);
        }

        /* --- MAIN CONTENT --- */
        .main-content {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .welcome-banner {
            background: linear-gradient(135deg, var(--kfc-red) 0%, #b80022 100%);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 40px;
            box-shadow: 0 10px 20px rgba(228, 0, 43, 0.2);
            position: relative;
            overflow: hidden;
        }
        .welcome-banner::after {
            content: '';
            position: absolute;
            right: -50px;
            top: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        .welcome-banner h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
            position: relative;
            z-index: 1;
        }
        .welcome-banner p {
            opacity: 0.9;
            font-size: 1rem;
            position: relative;
            z-index: 1;
        }

        /* --- DASHBOARD GRID --- */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 24px;
        }

        .dash-card {
            background: #fff;
            padding: 25px;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            display: flex;
            align-items: center;
            gap: 20px;
            text-decoration: none;
            color: var(--kfc-dark);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid transparent;
        }

        .dash-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            border-color: var(--kfc-red);
        }

        .card-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .card-icon i {
            font-size: 30px;
            color: #fff;
        }

        .card-text h3 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .card-text p {
            font-size: 0.8rem;
            color: #888;
            margin: 0;
        }

        /* Màu sắc cho các nhóm chức năng */
        .bg-blue { background-color: #3b82f6; }
        .bg-green { background-color: #10b981; }
        .bg-orange { background-color: #f59e0b; }
        .bg-red { background-color: #ef4444; }
        .bg-purple { background-color: #8b5cf6; }
        .bg-teal { background-color: #14b8a6; }
        .bg-pink { background-color: #ec4899; }
        .bg-indigo { background-color: #6366f1; }
        .bg-gray { background-color: #64748b; }
        .bg-cyan { background-color: #06b6d4; }

        @media (max-width: 768px) {
            .top-nav { padding: 15px; }
            .user-info { display: none; }
            .main-content { margin: 20px auto; }
            .welcome-banner { padding: 20px; }
            .welcome-banner h1 { font-size: 1.4rem; }
        }
    </style>
</head>
<body>

    <!-- TOP NAVIGATION -->
    <nav class="top-nav">
        <a href="{{ route('home') }}" class="nav-logo">
            <img src="{{ asset('images/kfclogo.png') }}" alt="KFC Logo">
            <span>Hệ thống HR</span>
        </a>

        <div class="nav-right">
            <div class="user-info">
                <div class="name">{{ auth()->user()->username }}</div>
                <div class="role-badge">{{ auth()->user()->role }}</div>
            </div>
            
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}
            </div>

            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class='bx bx-log-out'></i> Thoát
                </button>
            </form>
        </div>
    </nav>

    <!-- MAIN DASHBOARD CONTENT -->
    <div class="main-content">
        
        <div class="welcome-banner">
            <h1>Xin chào, {{ auth()->user()->username }}! 👋</h1>
            <p>Chào mừng bạn quay lại với Bảng điều khiển quản trị KFC.</p>
        </div>

        <div class="dashboard-grid">
            @if(auth()->user()->role == 'admin')
                <!-- Admin Cards -->
                <a href="{{ route('employees.index') }}" class="dash-card">
                    <div class="card-icon bg-blue"><i class='bx bxs-user-detail'></i></div>
                    <div class="card-text"><h3>Nhân viên</h3><p>Quản lý danh sách nhân sự</p></div>
                </a>
                <a href="{{ route('shifts.index') }}" class="dash-card">
                    <div class="card-icon bg-green"><i class='bx bxs-time-five'></i></div>
                    <div class="card-text"><h3>Ca làm việc</h3><p>Thiết lập ca làm</p></div>
                </a>
                <a href="{{ route('employee_shift.index') }}" class="dash-card">
                    <div class="card-icon bg-orange"><i class='bx bxs-calendar-check'></i></div>
                    <div class="card-text"><h3>Phân công ca</h3><p>Lên lịch trình cho nhân viên</p></div>
                </a>
                <a href="{{ route('positions.index') }}" class="dash-card">
                    <div class="card-icon bg-red"><i class='bx bxs-briefcase'></i></div>
                    <div class="card-text"><h3>Chức vụ</h3><p>Quản lý vị trí công việc</p></div>
                </a>
                <a href="{{ route('salaries.index') }}" class="dash-card">
                    <div class="card-icon bg-purple"><i class='bx bxs-wallet'></i></div>
                    <div class="card-text"><h3>Lương thưởng</h3><p>Tính toán và quản lý lương</p></div>
                </a>
                <a href="{{ route('admin.posts.index') }}" class="dash-card">
                    <div class="card-icon bg-teal"><i class='bx bxs-news'></i></div>
                    <div class="card-text"><h3>Bài viết</h3><p>Quản lý tin tức, bài viết</p></div>
                </a>
                <a href="{{ route('locations.index') }}" class="dash-card">
                    <div class="card-icon bg-pink"><i class='bx bxs-map'></i></div>
                    <div class="card-text"><h3>Địa chỉ quán</h3><p>Cập nhật thông tin chi nhánh</p></div>
                </a>
                <a href="{{ route('about.manager') }}" class="dash-card">
                    <div class="card-icon bg-gray"><i class='bx bxs-info-circle'></i></div>
                    <div class="card-text"><h3>Giới thiệu</h3><p>Quản lý trang về chúng tôi</p></div>
                </a>
                <a href="{{ route('users.index') }}" class="dash-card">
                    <div class="card-icon bg-indigo"><i class='bx bxs-shield-alt-2'></i></div>
                    <div class="card-text"><h3>Tài khoản</h3><p>Phân quyền hệ thống</p></div>
                </a>

            @elseif(auth()->user()->role == 'manager')
                <!-- Manager Cards -->
                <a href="{{ route('employees.index') }}" class="dash-card">
                    <div class="card-icon bg-blue"><i class='bx bxs-user-detail'></i></div>
                    <div class="card-text"><h3>Nhân viên</h3><p>Xem và quản lý nhân sự</p></div>
                </a>
                <a href="{{ route('shifts.index') }}" class="dash-card">
                    <div class="card-icon bg-green"><i class='bx bxs-time-five'></i></div>
                    <div class="card-text"><h3>Ca làm việc</h3><p>Theo dõi ca làm</p></div>
                </a>
                <a href="{{ route('employee_shift.index') }}" class="dash-card">
                    <div class="card-icon bg-orange"><i class='bx bxs-calendar-check'></i></div>
                    <div class="card-text"><h3>Phân công ca</h3><p>Lên lịch trình cho nhân viên</p></div>
                </a>
                <a href="{{ route('positions.index') }}" class="dash-card">
                    <div class="card-icon bg-red"><i class='bx bxs-briefcase'></i></div>
                    <div class="card-text"><h3>Chức vụ</h3><p>Xem chức vụ</p></div>
                </a>
                <a href="{{ route('salaries.index') }}" class="dash-card">
                    <div class="card-icon bg-purple"><i class='bx bxs-wallet'></i></div>
                    <div class="card-text"><h3>Lương thưởng</h3><p>Xem bảng lương</p></div>
                </a>
                <a href="{{ route('recruitments.manager') }}" class="dash-card">
                    <div class="card-icon bg-indigo"><i class='bx bxs-user-plus'></i></div>
                    <div class="card-text"><h3>Tuyển dụng</h3><p>Quản lý tin tuyển dụng</p></div>
                </a>
                <a href="{{ route('attendance.index') }}" class="dash-card">
                    <div class="card-icon bg-cyan"><i class='bx bxs-check-shield'></i></div>
                    <div class="card-text"><h3>Chấm công</h3><p>Xác nhận chấm công</p></div>
                </a>

            @elseif(auth()->user()->role == 'staff')
                <!-- Staff Cards -->
                <a href="{{ route('employees.index') }}" class="dash-card">
                    <div class="card-icon bg-blue"><i class='bx bxs-user-detail'></i></div>
                    <div class="card-text"><h3>Thông tin NV</h3><p>Xem thông tin cá nhân</p></div>
                </a>
                <a href="{{ route('shifts.index') }}" class="dash-card">
                    <div class="card-icon bg-green"><i class='bx bxs-time-five'></i></div>
                    <div class="card-text"><h3>Ca làm việc</h3><p>Xem lịch ca trong tuần</p></div>
                </a>
                <a href="{{ route('employee_shift.index') }}" class="dash-card">
                    <div class="card-icon bg-orange"><i class='bx bxs-calendar-check'></i></div>
                    <div class="card-text"><h3>Lịch phân công</h3><p>Xem lịch làm của mình</p></div>
                </a>
                <a href="{{ route('positions.index') }}" class="dash-card">
                    <div class="card-icon bg-red"><i class='bx bxs-briefcase'></i></div>
                    <div class="card-text"><h3>Chức vụ</h3><p>Xem vị trí hiện tại</p></div>
                </a>
                <a href="{{ route('salaries.index') }}" class="dash-card">
                    <div class="card-icon bg-purple"><i class='bx bxs-wallet'></i></div>
                    <div class="card-text"><h3>Bảng lương</h3><p>Xem chi tiết lương</p></div>
                </a>
                <a href="{{ route('attendance.index') }}" class="dash-card">
                    <div class="card-icon bg-cyan"><i class='bx bxs-check-shield'></i></div>
                    <div class="card-text"><h3>Chấm công</h3><p>Check-in / Check-out</p></div>
                </a>
            @endif
        </div>

    </div>

</body>
</html>