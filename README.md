<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Chạy local với Docker và MySQL

Laravel chạy trực tiếp trên máy; Docker chạy MySQL 8.0, phpMyAdmin và Mailpit.
Máy cần PHP 8.2+ (có `pdo_mysql`), Composer, Node.js tương thích Vite 7
(máy hiện tại dùng Node.js 24) và Docker Desktop ở chế độ Linux containers.

### Cài đặt lần đầu (PowerShell)

Mở Docker Desktop, chờ engine sẵn sàng, rồi mở terminal tại thư mục repo:

```powershell
docker compose up -d --wait
Copy-Item .env.example .env
composer install
php artisan key:generate
php artisan config:clear
php artisan migrate --seed
php artisan storage:link
npm ci
npm run build
php artisan serve
```

Chỉ copy `.env.example` khi chưa có `.env`. Mẫu đã cấu hình database local:
`127.0.0.1:3308`, database `cua_hang_the_thao`, user/password `sport_shop`.
Laravel chạy trên máy nên dùng host `127.0.0.1`, không dùng tên service `mysql`.
`.env` là cấu hình riêng của máy và đã được Git bỏ qua; không commit file này.
Mẫu cũng đã trỏ `AUTH_MODEL` về `App\Models\Account` và cấu hình đúng các bảng
session, cache, queue, đặt lại mật khẩu theo tên tiếng Việt trong migrations.
Nếu dùng `.env` cũ của nhóm, cần bổ sung các biến này từ `.env.example`.

`migrate --seed` ở trên dành cho database mới, trống. Nếu đã nhập dữ liệu của
nhóm thì chỉ chạy `php artisan migrate`, không chạy lại seeder.

| Dịch vụ | Địa chỉ | Đăng nhập |
| --- | --- | --- |
| Website | http://127.0.0.1:8000 | Khách: `an.nguyen@gmail.com` / `Khach@123` |
| Quản trị | http://127.0.0.1:8000/admin | `admin@sport.vn` / `Admin@123` |
| phpMyAdmin | http://127.0.0.1:8080 | `sport_shop` / `sport_shop` |
| Mailpit | http://127.0.0.1:8025 | Xem email thử nghiệm, không gửi email thật |

Các tài khoản website có sau khi chạy seeder. Mailpit nhận SMTP tại
`127.0.0.1:1025`, đã cấu hình trong `.env.example`.

### Những lần chạy tiếp theo

```powershell
docker compose up -d --wait
php artisan serve
```

Khi sửa CSS/JS, mở terminal thứ hai chạy `npm run dev`; nếu không chạy Vite
dev server thì chạy lại `npm run build` sau khi sửa giao diện.
Trên Windows, dùng các lệnh này thay cho `composer run dev` vì script đó còn
khởi động Laravel Pail, cần extension `pcntl`.

Nhấn `Ctrl+C` để dừng Laravel. Dừng container bằng `docker compose stop`.
Dữ liệu MySQL nằm trong volume `mysql_data`; `docker compose down` vẫn giữ
dữ liệu, còn `docker compose down -v` sẽ xóa volume và dữ liệu database.
Thông tin đăng nhập trong Compose chỉ dành cho môi trường local.

Nếu báo không kết nối được Docker engine, mở Docker Desktop và kiểm tra
`docker version`. Nếu MySQL không kết nối được, kiểm tra `docker compose ps`
và `docker compose logs mysql`. Đổi mật khẩu trong Compose không tự đổi mật
khẩu của database đã tồn tại trong volume.

Nếu Docker báo `all predefined address pools have been fully subnetted`, máy
đã dùng hết các dải mạng cấp tự động. Tạo file `docker-compose.override.yml`
(được Git bỏ qua) để chọn một subnet chưa trùng mạng Docker, LAN hoặc VPN:

```yaml
networks:
  default:
    ipam:
      config:
        - subnet: 10.203.0.0/24
```

Đây là ví dụ; kiểm tra `docker network inspect` và bảng định tuyến trên máy
trước khi chọn subnet. Sau đó chạy lại `docker compose up -d --wait`.

## Quản lý tài khoản

Đăng nhập bằng tài khoản có role `admin`, chọn **Tài khoản** trong menu quản trị,
hoặc mở `/admin/accounts`. Nhân viên không có quyền truy cập mục này.

- Tìm kiếm theo tên, email, số điện thoại hoặc mã nhân viên; lọc theo role và trạng thái.
- Tạo khách hàng, nhân viên hoặc quản trị viên; sửa thông tin và đổi role nhân viên ↔ admin.
- Khóa/mở khóa và cấp lại mật khẩu sẽ thu hồi các phiên đăng nhập cũ của tài khoản đích.
- Chỉ xóa được tài khoản chưa có bất kỳ đơn hàng nào, kể cả đơn đã hủy. Giỏ hàng và yêu thích sẽ được dọn cùng hồ sơ.
- Không được tự khóa, xóa, đổi email, hạ quyền hoặc cấp lại mật khẩu của tài khoản đang đăng nhập tại đây.

Chức năng sử dụng các bảng sẵn có, không có migration mới. Cần giữ
`SESSION_DRIVER=database`, `SESSION_TABLE=phien_dang_nhap` và session dùng cùng
kết nối database với ứng dụng để thu hồi phiên trong cùng transaction.
Mật khẩu chỉ được nhập khi tạo/cấp lại, không hiển thị mật khẩu đã lưu.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
