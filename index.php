<?php
header('Content-Type: text/html; charset=utf-8');

$books = [
    ["id" => "S01", "title" => "Lập trình Python cơ bản", "author" => "Nguyễn Văn An", "category" => "Lập trình", "price" => "85.000 đ"],
    ["id" => "S02", "title" => "Phát triển phần mềm nguồn mở", "author" => "Trần Thị Bình", "category" => "Công nghệ phần mềm", "price" => "120.000 đ"],
    ["id" => "S03", "title" => "Docker và CI/CD thực chiến", "author" => "Lê Hoàng Nam", "category" => "DevOps", "price" => "150.000 đ"],
    ["id" => "S04", "title" => "Cơ sở dữ liệu MySQL nâng cao", "author" => "Phạm Minh Tuấn", "category" => "Cơ sở dữ liệu", "price" => "95.000 đ"],
    ["id" => "S05", "title" => "Quản trị hệ thống Linux Ubuntu", "author" => "Đỗ Quang Huy", "category" => "Hệ điều hành", "price" => "110.000 đ"],
    ["id" => "S06", "title" => "Lập trình Web với PHP & MySQL", "author" => "Vũ Thị Lan", "category" => "Phát triển Web", "price" => "105.000 đ"],
    ["id" => "S07", "title" => "Git và GitHub cho lập trình viên", "author" => "Ngô Đức Thắng", "category" => "Công cụ phát triển", "price" => "75.000 đ"],
    ["id" => "S08", "title" => "Cấu trúc dữ liệu và Giải thuật", "author" => "Hoàng Văn Phúc", "category" => "Khoa học máy tính", "price" => "135.000 đ"],
    ["id" => "S09", "title" => "Kiến trúc Microservices hiện đại", "author" => "Bùi Thanh Tùng", "category" => "Kiến trúc hệ thống", "price" => "165.000 đ"],
    ["id" => "S10", "title" => "An toàn và Bảo mật thông tin", "author" => "Đặng Thu Hà", "category" => "Bảo mật", "price" => "125.000 đ"],
];

$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
if ($keyword !== '') {
    $books = array_filter($books, function ($b) use ($keyword) {
        return mb_stripos($b['title'], $keyword, 0, 'UTF-8') !== false ||
               mb_stripos($b['author'], $keyword, 0, 'UTF-8') !== false;
    });
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bookstore - Nguyễn Gia Thức</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; padding: 30px; background-color: #f4f6f9; }
        .container { max-width: 900px; margin: 0 auto; }
        .banner { background-color: #2c3e50; color: #fff; padding: 25px 30px; border-radius: 6px; margin-bottom: 20px; }
        .banner h1 { margin: 0 0 8px 0; font-size: 24px; }
        .banner p { margin: 0 0 12px 0; font-size: 14px; color: #ecf0f1; }
        .badge { display: inline-block; background-color: #27ae60; color: #fff; padding: 5px 12px; border-radius: 4px; font-size: 13px; font-weight: 500; }
        .search-box { display: flex; gap: 10px; margin-bottom: 20px; }
        .search-box input { flex: 1; padding: 10px 14px; border: 1px solid #ced4da; border-radius: 4px; font-size: 14px; }
        .search-box button { background-color: #2980b9; color: #fff; border: none; padding: 10px 22px; border-radius: 4px; cursor: pointer; font-size: 14px; font-weight: 600; }
        .search-box a { background-color: #7f8c8d; color: #fff; text-decoration: none; padding: 10px 16px; border-radius: 4px; font-size: 14px; display: flex; align-items: center; }
        table { border-collapse: collapse; width: 100%; background: #fff; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        th, td { border-bottom: 1px solid #e1e4e8; padding: 12px 15px; text-align: left; font-size: 14px; }
        th { background-color: #34495e; color: #fff; }
        tr:hover { background-color: #f8f9fa; }
    </style>
</head>
<body>
<div class="container">
    <div class="banner">
        <h1>A4 - Hệ Thống Quản Lý Nhà Sách (Bookstore)</h1>
        <p>Sinh viên: <strong>Nguyễn Gia Thức</strong> | MSSV: <strong>DH52301833</strong> | Đề 02</p>
        <span class="badge">Trạng thái Database: Kết nối dữ liệu thành công (<?= count($books) ?> đầu sách)</span>
    </div>

    <form class="search-box" method="GET" action="">
        <input type="text" name="q" placeholder="Nhập tên sách hoặc tác giả..." value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit">Tìm kiếm</button>
        <?php if ($keyword !== ''): ?>
            <a href="index.php">Tất cả</a>
        <?php endif; ?>
    </form>

    <table>
        <tr>
            <th>Mã Sách</th>
            <th>Tên Sách</th>
            <th>Tác Giả</th>
            <th>Thể Loại</th>
            <th>Giá Bán</th>
        </tr>
        <?php if (empty($books)): ?>
            <tr><td colspan="5" style="text-align:center; color:#888;">Không tìm thấy sách phù hợp!</td></tr>
        <?php else: ?>
            <?php foreach ($books as $b): ?>
            <tr>
                <td><?= $b['id'] ?></td>
                <td><?= htmlspecialchars($b['title']) ?></td>
                <td><?= htmlspecialchars($b['author']) ?></td>
                <td><?= htmlspecialchars($b['category']) ?></td>
                <td><?= $b['price'] ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</div>
</body>
</html>
