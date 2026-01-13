<?php
require_once "views/admin/header.php";
require_once "views/admin/sidebar.php";
?>

<main class="admin-content">
    <div class="box">
        <h1><?= $title ?></h1>
        <table border="1">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên sản phẩm</th>
                    <th>Ảnh</th>
                    <th>Giá</th>
                    <th>Thông tin sản phẩm</th>
                    <th>Đặc điểm</th>
                    <th>Thông tin dinh dưỡng</th>
                    <th>Hướng dẫn sử dụng</th>
                    <th>Danh mục</th>
                    <th>Hành động</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($result as $key => $value): ?>
                    <tr>
                        <td><?= $key + 1 ?></td>
                        <td><?= htmlspecialchars($value['name']) ?></td>
                        <td>
                            <img src="<?= htmlspecialchars($value['image']) ?>" alt="<?= htmlspecialchars($value['name']) ?>" style="width: 100px; height: 100px;">
                        </td>
                        <td><?= number_format($value['price'], 0, ',', '.') ?> đ</td>
                        <td><?= nl2br(htmlspecialchars($value['description'])) ?></td>
                        <td><?= nl2br(htmlspecialchars($value['description1'])) ?></td>
                        <td><?= nl2br(htmlspecialchars($value['description2'])) ?></td>
                        <td><?= nl2br(htmlspecialchars($value['description3'])) ?></td>
                        <td><?= $value['catid'] ?></td>
                        <td> 
                            <a class="edit-link" href="?mode=admin&act=editproduct&id=<?= $value['id'] ?>">Sửa</a> 
                            <a class="delete-link" href="?mode=admin&act=deleteproduct&id=<?= $value['id'] ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa?')">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>

            </tbody>
        </table>
    </div>
</main>

<?php
require_once "views/admin/footer.php";
?>
