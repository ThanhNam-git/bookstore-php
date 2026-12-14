
<?php
require 'config.php';

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

// ===== THEM SACH =====
if ($conn && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $title  = trim($_POST['title']);
    $author = trim($_POST['author']);
    $price  = (float)$_POST['price'];
    if ($title !== '') {
        $stmt = $conn->prepare('INSERT INTO books (title, author, price) VALUES (?, ?, ?)');
        $stmt->bind_param('ssd', $title, $author, $price);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: index.php');
    exit;
}

// ===== XOA SACH =====
if ($conn && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = (int)$_POST['id'];
    $stmt = $conn->prepare('DELETE FROM books WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    header('Location: index.php');
    exit;
}

// ===== LAY DANH SACH SACH =====
$books = array();
if ($conn) {
    $rs = $conn->query('SELECT id, title, author, price FROM books ORDER BY id');
    if ($rs) {
        while ($row = $rs->fetch_assoc()) { $books[] = $row; }
    } else {
        $db_error = 'Lỗi truy vấn: ' . $conn->error;
    }
} else {
    // Khong co database (vd tren hosting chua tao DB) -> du lieu mau
    $books = array(
        array('id' => 1, 'title' => 'Lập trình PHP căn bản', 'author' => 'Nguyễn Văn A', 'price' => 85000),
        array('id' => 2, 'title' => 'Docker cho người mới',   'author' => 'Trần Thị B',  'price' => 120000),
        array('id' => 3, 'title' => 'Git & GitHub',          'author' => 'Lê Văn C',    'price' => 99000),
                array('id' => 4, 'title' => 'MySQL thực hành',      'author' => 'Phạm Văn D',  'price' => 75000),
    );
}
$version = 'v3.0';  

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bookstore</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 860px; margin: 30px auto; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
        .info { color: #555; font-size: 14px; }
        .err { color: #c00; }
        form.inline { display: inline; }
        input { padding: 5px; }
    </style>
</head>
<body>
<h1>📚 Bookstore</h1>
<p class="info">
    Phiên bản: <b><?php echo e($version); ?></b> |
    PHP: <b><?php echo phpversion(); ?></b> |
    Database: <b><?php echo $conn ? 'MySQL ' . e($conn->server_info) : 'không kết nối (dữ liệu mẫu)'; ?></b>
</p>
<?php if ($db_error) { ?><p class="err"><?php echo e($db_error); ?></p><?php } ?>

<?php if ($conn) { ?>
<form method="post">
    <input type="hidden" name="action" value="add">
    <input name="title" placeholder="Tên sách" required>
    <input name="author" placeholder="Tác giả">
    <input name="price" type="number" step="1000" placeholder="Giá">
    <button type="submit">Thêm sách</button>
</form>
<br>
<?php } ?>

<table>
    <tr><th>ID</th><th>Tên sách</th><th>Tác giả</th><th>Giá (đ)</th><?php if ($conn) { ?><th></th><?php } ?></tr>
    <?php foreach ($books as $b) { ?>
    <tr>
        <td><?php echo (int)$b['id']; ?></td>
        <td><?php echo e($b['title']); ?></td>
        <td><?php echo e($b['author']); ?></td>
        <td><?php echo number_format($b['price'], 0, ',', '.'); ?></td>
        <?php if ($conn) { ?>
        <td>
            <form class="inline" method="post">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?php echo (int)$b['id']; ?>">
                <button type="submit">Xóa</button>
            </form>
        </td>
        <?php } ?>
    </tr>
    <?php } ?>
</table>
</body>
</html>
