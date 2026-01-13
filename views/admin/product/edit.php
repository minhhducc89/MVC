<?php require_once "views/admin/header.php"; ?>
<?php require_once "views/admin/sidebar.php"; ?>

<main class="admin-content">
    <div class="box">
        <h1><?= $title ?></h1>
        <form method="POST" action="?mode=admin&act=editproduct" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $product['id'] ?>">
            <label>Tên sản phẩm</label>
            <input type="text" name="name" value="<?= $product['name'] ?>"><br>

            <label>Chọn danh mục</label>
            <select name="catid">
                <?php foreach ($category as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $product['catid'] ? 'selected' : '' ?>>
                        <?= $cat['name'] ?>
                    </option>
                <?php endforeach; ?>
            </select><br>

            <label>Ảnh hiện tại</label><br>
            <img src="<?= $product['image'] ?>" width="100"><br>

            <label>Chọn ảnh mới (nếu muốn thay đổi)</label>
            <input type="file" name="image"><br><br>

            <label>Giá</label>
            <input type="number" name="price" value="<?= $product['price'] ?>"><br><br>

            <label>THÔNG TIN SẢN PHẨM</label><br>
            <textarea name="description"><?= $product['description'] ?></textarea><br>
            <label>Đặc điểm</label><br>
            <textarea name="description1"><?= $product['description1'] ?></textarea><br><br>
            <label>Thông tin dinh dưỡng</label><br>
            <textarea name="description2"><?= $product['description2'] ?></textarea><br><br>
            <label>Hướng dẫn sử dụng</label><br>
            <textarea name="description3"><?= $product['description3'] ?></textarea><br><br>

            <button type="submit">Cập nhật</button>
        </form>
    </div>
</main>

<?php require_once "views/admin/footer.php"; ?>
