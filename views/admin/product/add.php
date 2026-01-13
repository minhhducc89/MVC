<?php
require_once "views/admin/header.php";
require_once "views/admin/sidebar.php";
?>

<main class="admin-content">
    <div class="box">
        <h1><?= $title ?></h1>
        <form method="POST" action="<?= BASE_URL ?>?mode=admin&act=addproduct" enctype="multipart/form-data">
            <label>Tên sản phẩm</label><br>
            <input type="text" name="name" placeholder="Tên sản phẩm"/><br><br>

            <label>Chọn danh mục</label><br>
            <select name="catid">
                <option value="0">Chọn danh mục</option>
                <?php foreach ($category as $key => $value): ?>
                    <option value="<?= $value['id'] ?>"><?= $value['name'] ?></option>
                <?php endforeach; ?>
            </select><br><br>

            <label>Ảnh sản phẩm</label><br>
            <input type="file" name="image"/><br><br>

            <label>Giá sản phẩm</label><br>
            <input type="number" name="price"/><br><br>

            <label>THÔNG TIN SẢN PHẨM</label>
            <textarea name="description"></textarea><br><br>

            <label>Đặc điểm</label>
            <textarea name="description1"></textarea><br><br>

            <label>Thông tin dinh dưỡng</label>
            <textarea name="description2"></textarea><br><br>

            <label>Hướng dẫn sử dụng</label>
            <textarea name="description3"></textarea><br><br>

            <button type="submit">Thêm mới</button>
        </form>
    </div>
</main>

<?php
require_once "views/admin/footer.php";
?>
