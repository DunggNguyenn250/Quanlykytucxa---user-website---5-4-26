<?php
// Danh sách Sự Cố (Phía Sinh Viên)

if (!isset($incidents) || empty($incidents)) {
    echo '<div class="alert alert-error" style="margin: 20px; font-family: sans-serif;">Chưa có sự cố nào được ghi nhận.</div>';
    return;
}

$pageTitle = 'Thông tin Sự cố Của Tôi';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - Quản Lý Ký Túc Xá</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>Public/css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }

        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .form-header {
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #ecf0f1;
        }

        .form-header h1 {
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 600;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 5px rgba(52, 152, 219, 0.3);
        }

        .form-group.required label::after {
            content: " *";
            color: #e74c3c;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-row .form-group {
            margin-bottom: 0;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
            font-size: 14px;
            font-weight: 600;
            text-align: center;
        }

        .btn-success {
            background: #27ae60;
            color: white;
        }

        .btn-success:hover {
            background: #229954;
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .back-link {
            color: #3498db;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            display: inline-block;
            margin-bottom: 15px;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="form-header" style="max-width: 600px; margin: 20px auto 0;">
        <a href="<?= BASE_URL ?>dashboard" class="back-link">← Quay lại trang chủ</a>
        <h1><?= htmlspecialchars($pageTitle) ?></h1>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div style="max-width: 600px; margin: 0 auto;">
            <div class="alert-error">⚠️ <?= $_SESSION['error'] ?></div>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php foreach ($incidents as $incident): ?>
    <div class="form-container" style="margin-bottom: 20px;">
    <form method="POST" action="">
        <!-- Row 1: Mã Sự Cố & Mã Phòng -->
        <div class="form-row">
            <div class="form-group required">
                <label for="masuco">Mã Sự Cố</label>
                <input
                    type="text"
                    id="masuco"
                    name="masuco"
                    value="<?= htmlspecialchars($incident['masuco'] ?? '') ?>"
                    readonly
                >
            </div>

            <div class="form-group required">
                <label for="maphong">Mã Phòng</label>
                <input
                    type="text"
                    id="maphong"
                    name="maphong"
                    value="<?= htmlspecialchars($incident['maphong'] ?? '') ?>"
                    readonly
                >
            </div>
        </div>

        <!-- Row 2: Mô Tả -->
        <div class="form-row">
            <div class="form-group required" style="width:100%">
                <label for="mota">Mô Tả</label>
                <textarea
                    id="mota"
                    name="mota"
                    rows="5"
                    readonly
                ><?= htmlspecialchars($incident['mota'] ?? '') ?></textarea>
            </div>
        </div>

        <!-- Row 3: Ngày Báo & Trạng Thái (input text) -->
        <div class="form-row">
            <div class="form-group required">
                <label for="ngaybao">Ngày Báo</label>
                <input
                    type="date"
                    id="ngaybao"
                    name="ngaybao"
                    value="<?= htmlspecialchars($incident['ngaybao'] ?? '') ?>"
                    readonly
                >
            </div>

            <div class="form-group required">
                <label for="trangthai">Trạng Thái</label>
                <input
                    type="text"
                    id="trangthai"
                    name="trangthai"
                    value="<?= htmlspecialchars($incident['trangthai'] ?? '') ?>"
                    readonly
                >
            </div>
        </div>

        <div class="form-actions">
            <!-- Nếu muốn cho phép cập nhật, bỏ readonly và bật nút submit -->
            <!-- <button type="submit" class="btn btn-primary">Cập Nhật</button> -->
        </div>
    </form>
    </div>
    <?php endforeach; ?>

</body>
</html>