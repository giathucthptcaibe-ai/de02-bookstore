<?php
header('Content-Type: text/html; charset=utf-8');

$books = [
    ["id" => 1, "title" => "Lập trình Python cơ bản", "author" => "Nguyễn Văn An", "category" => "Lập trình", "price" => "85.000 đ"],
    ["id" => 2, "title" => "Phát triển phần mềm nguồn mở", "author" => "Trần Thị Bình", "category" => "Công nghệ phần mềm", "price" => "120.000 đ"],
    ["id" => 3, "title" => "Docker và CI/CD thực chiến", "author" => "Lê Hoàng Nam", "category" => "DevOps", "price" => "150.000 đ"],
    ["id" => 4, "title" => "Cơ sở dữ liệu MySQL nâng cao", "author" => "Phạm Minh Tuấn", "category" => "Cơ sở dữ liệu", "price" => "95.000 đ"],
    ["id" => 5, "title" => "Quản trị hệ thống Linux Ubuntu", "author" => "Đỗ Quang Huy", "category" => "Hệ điều hành", "price" => "110.000 đ"],
    ["id" => 6, "title" => "Lập trình Web với PHP & MySQL", "author" => "Vũ Thị Lan", "category" => "Phát triển Web", "price" => "105.000 đ"],
    ["id" => 7, "title" => "Git và GitHub cho lập trình viên", "author" => "Ngô Đức Thắng", "category" => "Công cụ phát triển", "price" => "75.000 đ"],
    ["id" => 8, "title" => "Cấu trúc dữ liệu và Giải thuật", "author" => "Hoàng Văn Phúc", "category" => "Khoa học máy tính", "price" => "135.000 đ"],
    ["id" => 9, "title" => "Kiến trúc Microservices hiện đại", "author" => "Bùi Thanh Tùng", "category" => "Kiến trúc hệ thống", "price" => "165.000 đ"],
    ["id" => 10, "title" => "An toàn và Bảo mật thông tin", "author" => "Đặng Thu Hà", "category" => "Bảo mật", "price" => "125.000 đ"],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bookstore - Đề 02</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f9fafb; }
        h2 { color: #1f2937; }
        table { border-collapse: collapse; width: 850px; background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #d1d5db; padding: 10px 14px; text-align: left; }
        th { background-color: #2563eb; color: #fff; }
        tr:nth-child(even) { background-color: #f3f4f6; }
    </style>
</head>
<body>
    <h2>Danh sách Sách - Bookstore (Nguyễn Gia Thức - DH52301833)</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Tên sách</th>
            <th>Tác giả</th>
            <th>Thể loại</th>
            <th>Giá bán</th>
        </tr>
        <?php foreach ($books as $b): ?>
        <tr>
            <td><?= $b['id'] ?></td>
            <td><?= $b['title'] ?></td>
            <td><?= $b['author'] ?></td>
            <td><?= $b['category'] ?></td>
            <td><?= $b['price'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
