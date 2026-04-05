# Kiến Trúc MVC - Student Module

## Cấu Trúc Thư Mục (Hoàn Toàn)

```
QuanLyKTX_MVC/
├── Modules/
│   └── Student/
│       ├── Controllers/              ← Logic xử lý
│       │   ├── StudentController.php
│       │   ├── StudentExportController.php
│       │   └── StudentImportController.php
│       ├── Views/                    ← Giao diện
│       │   └── import.php
│       ├── Models/                   ← Models (nếu cần)
│       ├── Repositories/
│       ├── student.php               ← Entry point chính (CRUD)
│       ├── student_export.php        ← Entry point xuất CSV
│       └── student_import.php        ← Entry point nhập CSV
│
├── student.php                       ← WRAPPER REDIRECT (→ Modules/Student/student.php)
├── student_export.php                ← WRAPPER REDIRECT (→ Modules/Student/student_export.php)
├── student_import.php                ← WRAPPER REDIRECT (→ Modules/Student/student_import.php)
│
├── Config/
│   └── Database.php
└── Core/
    └── ...
```

## Luồng Xử Lý

### User truy cập `student.php` ở root

1. Root `student.php` nhận request
2. Redirect sang `Modules/Student/student.php` (URL bar thay đổi)
3. Modules/Student/student.php xử lý:
   - Require Database.php từ Config/
   - CRUD: list, add, edit, delete
4. Render HTML

### User click "📥 Xuất Excel"

1. Link trỏ tới `student_export.php` ở root
2. Root file redirect sang `Modules/Student/student_export.php`
3. File này require `StudentExportController.php`
4. Controller gọi Database, export CSV, stream file

### User click "📤 Nhập Excel"

1. Link trỏ tới `student_import.php` ở root
2. Root file redirect sang `Modules/Student/student_import.php`
3. File này require `StudentImportController.php`
4. Controller xử lý upload, validation, database insert
5. Render view `Modules/Student/Views/import.php`

## Namespace & Paths

- Controllers: `namespace Modules\Student\Controllers;`
- Database require: `require_once __DIR__ . '/../../../Config/Database.php';`
- Redirect path: `/HellomynameisPencilan/QuanLyKTX_MVC/index.php` (absolute từ web root)

## Đặc Điểm MVC

✅ **Controllers**: Logic xử lý (CRUD, import, export)
✅ **Views**: Template HTML (form, danh sách,...)
✅ **Models**: Tương tác database (nếu cần)
✅ **Entry Points**: File gốc ở `QuanLyKTX_MVC/` root

## Namespace

- `Modules\Student\Controllers\StudentController`
- `Modules\Student\Controllers\StudentExportController`
- `Modules\Student\Controllers\StudentImportController`

## Lợi Ích Của Cấu Trúc Này

1. **Tách biệt logic**: Mỗi controller có trách nhiệm riêng
2. **Dễ bảo trì**: Tìm code được tổ chức rõ ràng
3. **Có thể mở rộng**: Dễ thêm các controller mới
4. **Theo chuẩn MVC**: Tuân thủ kiến trúc chuẩn

## Bước Tiếp Theo

Áp dụng cùng pattern này cho các module khác:

- Room (Phòng)
- Contract (Hợp Đồng)
- Payment (Thanh Toán)
- Incident (Sự Cố)
