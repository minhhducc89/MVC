<?php
require_once "views/admin/header.php";
require_once "views/admin/sidebar.php";
?>

<main class="admin-content">
    <div class="box">
        <h2><?= $title ?></h2>
        <form method="POST" action="<?=BASE_URL?>?mode=admin&act=editcategory">
            <input type="hidden" name="id" value="<?= $category['id'] ?>">
            <label>Tên danh mục:</label>
            <input type="text" name="name" value="<?= $category['name'] ?>"><br>

            <label>Loại:</label><br>
            <select name="type">
                <option value="0" <?= $category['type'] == 0 ? 'selected' : '' ?>>Tin tức</option>
                <option value="1" <?= $category['type'] == 1 ? 'selected' : '' ?>>Sản phẩm</option>
            </select><br><br>

            <button type="submit">Cập nhật</button>
        </form>
    </div>
</main>

<?php
require_once "views/admin/footer.php";
?>
