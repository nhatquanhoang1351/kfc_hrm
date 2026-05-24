# 🍗 Website Quản Lý Nhân Sự Cửa Hàng KFC (Laravel Framework)

![Laravel Version](https://img.shields.io/badge/Laravel-v10.x-red)
![PHP Version](https://img.shields.io/badge/PHP-v8.1+-blue)
![Database](https://img.shields.io/badge/Database-MySQL-orange)
![License](https://img.shields.io/badge/License-MIT-green)

Hệ thống Website Quản lý Nhân sự nội bộ dành riêng cho chi nhánh cửa hàng thức ăn nhanh KFC. Dự án được xây dựng dựa trên kiến trúc mẫu **MVC** của **Laravel Framework** và cơ sở dữ liệu quan hệ **MySQL**, giúp tối ưu hóa toàn bộ quy trình vận hành, xếp ca trực và tính toán lương thưởng tự động cho đội ngũ nhân viên Part-time và Full-time.

---

## 🚀 Tính Năng Cốt Lõi

### 1. Phân Hệ Công Khai (Guest & Candidate Site)
* **Trang chủ thương hiệu:** Hiển thị thông tin truyền thông, banner KFC, bản đồ định vị vị trí chi nhánh và tích hợp luồng danh mục tin tức nội bộ mới nhất.
* **Biểu mẫu ứng tuyển trực tuyến (`recruitments`):** Cho phép ứng viên vãng lai nộp hồ sơ xin việc (Họ tên, SĐT, Email, Vị trí mong muốn, cơ sở làm việc) trực tiếp lên hệ thống quản trị.

### 2. Phân Hệ Quản Trị (Admin & Manager Dashboard)
* **Xác thực & Phân quyền:** Quản lý tài khoản người dùng và bảo mật hệ thống chặt chẽ với 3 vai trò phân cấp rõ ràng bằng Middleware: `Admin`, `Manager`, và `Staff`.
* **Quản lý Nhân sự (CRUD Employees):** Theo dõi hồ sơ nhân viên chi tiết (Họ tên, Email, Chức vụ, Mức lương theo giờ, Trạng thái hoạt động `Active/Inactive`).
* **Quản lý Danh mục Chức vụ (`positions`):** Định nghĩa cấu trúc tổ chức (Quản lý, Đầu bếp, Order/Thu ngân, Phụ bàn) và áp đơn giá lương cơ bản theo giờ làm.
* **Thiết lập Ca làm việc (`shifts`):** Định hình khung giờ chuẩn cố định cho các ca làm việc (Ca sáng, Ca chiều, Ca tối).
* **Điều độ Lịch trực tuần (`employee_shifts`):** Phân công linh hoạt ca làm việc hàng ngày cho nhân viên, tránh trùng lặp lịch biểu.
* **Tính toán Lương tự động (`salary`):** Tự động kết xuất bảng lương cuối tháng bằng cách tổng hợp số giờ công đã duyệt từ lịch sử chấm công nhân với đơn giá lương theo giờ của từng chức vụ.
* **Quản lý Chi nhánh (`locations`):** Cập nhật linh hoạt mạng lưới địa chỉ cửa hàng đồng bộ với form ứng tuyển của ứng viên.

### 3. Phân Hệ Nhân Viên (Staff Portal)
* **Chấm công điện tử thời gian thực:** Nhân viên thực hiện Check-in nhận ca và Check-out giao ca trực tiếp trên hệ thống dựa theo mốc giờ chuẩn của máy chủ (Server-side time).
* **Tra cứu cá nhân:** Nhân viên chủ động theo dõi lịch phân ca trực tuần và đối soát phiếu lương thực nhận hàng tháng minh bạch.

---

## 🛠️ Công Nghệ Sử Dụng

* **Backend:** PHP >= 8.1, Laravel Framework v10.x
* **Frontend:** Blade Template Engine, HTML5, CSS3, Bootstrap, JavaScript
* **Database:** MySQL (Hỗ trợ Eloquent ORM và Database Migrations & Seeders)
* **Thời gian hệ thống:** Thư viện Carbon PHP

---

Hướng Dẫn Cài Đặt và Triển Khai Cục Bộ (Localhost)
Để chạy thử nghiệm dự án trên máy tính cá nhân, bạn hãy thực hiện lần lượt các bước sau:

1. Tải mã nguồn về máy
Bash
git clone [https://github.com/hoangnhatquan/kfc-hrm-laravel.git](https://github.com/hoangnhatquan/kfc-hrm-laravel.git)
cd kfc-hrm-laravel
2. Cài đặt các gói thư viện phụ thuộc phụ trợ (Dependencies)
Bash
composer install
npm install && npm run dev
3. Cấu hình tệp môi trường .env
Sao chép tệp .env.example thành .env:

Bash
cp .env.example .env
Mở tệp .env vừa tạo và chỉnh sửa các thông số kết nối cơ sở dữ liệu MySQL thực tế của bạn:

Ini, TOML
APP_NAME=Laravel
APP_ENV=local
APP_KEY=base64:7pbjW5/AHTsEVf5FlTY4WxmAcJOroTbnIRzStndEuDo=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cafe_hrm223
DB_USERNAME=root
DB_PASSWORD=
4. Khởi tạo Khóa bảo mật ứng dụng
Bash
php artisan key:generate
5. Thực thi di cư cấu trúc và Bơm dữ liệu mẫu vào CSDL
Đảm bảo bạn đã bật XAMPP/WampServer (MySQL dịch vụ). Tiến hành tạo một database trống mang tên cafe_hrm223 trên phpMyAdmin, sau đó chạy lệnh:

Bash
php artisan migrate --seed
6. Khởi chạy máy chủ ảo hệ thống
Bash
php artisan serve
Bây giờ, bạn có thể truy cập hệ thống trực tiếp trên trình duyệt thông qua đường dẫn: http://127.0.0.1:8000
