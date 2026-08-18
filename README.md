# WordPress Docker Project

## Chạy dự án

```powershell
docker compose up -d
```

## Truy cập

- WordPress: http://localhost:8080
- phpMyAdmin: http://localhost:8081

## Dừng dự án

```powershell
docker compose down
```

Xóa luôn dữ liệu (database + wp-content):

```powershell
docker compose down -v
```

## Thông tin đăng nhập database mặc định

- Database: wordpress
- User: wordpress
- Password: wordpress
- Root password: rootpassword

Nên đổi các giá trị này trong `docker-compose.yml` trước khi deploy thật.
