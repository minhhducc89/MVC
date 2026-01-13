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
                    <th>Tên danh mục</th>
                    <th>Loại</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($result as $key => $value): ?>
                    <?php $type = $value['type'] == 0 ? 'Tin tức' : 'Sản phẩm'; ?>
                    <tr>
                        <td><?= $key + 1 ?></td>
                        <td><?= htmlspecialchars($value['name']) ?></td>
                        <td><?= $type ?></td>
                        <td>
                            <a class="edit-link" href="?mode=admin&act=editcategory&id=<?= $value['id'] ?>">Sửa</a> 
                            <a class="delete-link" href="?mode=admin&act=deletecategory&id=<?= $value['id'] ?>" onclick="return confirm('Bạn có chắc muốn xóa?');">Xóa</a>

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
