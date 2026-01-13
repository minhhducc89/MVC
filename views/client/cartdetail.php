<?php require_once 'header.php'; ?>

<main>
    <div class="container">
        <h1>Giỏ hàng của bạn</h1>
        <?php if (!empty($cartItems)): ?>
            <table border="1" cellpadding="10" cellspacing="0" width="100%">
                <tr>
                    <th>Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Tổng</th>
                    <th>Xóa</th>
                </tr>
                <?php 
                $total = 0;
                foreach ($cartItems as $item): 
                    $itemTotal = $item['price'] * $item['quantity'];
                    $total += $itemTotal;
                ?>
                    <tr>
                        <td><img src="<?=$item['image'] ?>" width="80"></td>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><?= number_format($item['price'], 0, ',', '.') ?>₫</td>
                        <td>
                            <form method="POST" action="<?= BASE_URL ?>?act=updatecart" style="display:inline-block">
                                <input type="hidden" name="productid" value="<?= $item['productid'] ?>">
                                <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" style="width:50px">
                                <button type="submit">Cập nhật</button>
                            </form>
                        </td>
                        <td><?= number_format($itemTotal, 0, ',', '.') ?>₫</td>
                        <td>
                            <a href="<?= BASE_URL ?>?act=deletecartitem&id=<?= $item['productid'] ?>" 
                               onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                               <i class='bx  bx-trash'  ></i> 
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <h3>Tổng cộng: <?= number_format($total, 0, ',', '.') ?>₫</h3>
            <p><a href="#"><button>Thanh toán</button></a></p>
        <?php else: ?>
            <p>Giỏ hàng trống.</p>
        <?php endif; ?>
    </div>
</main>

<?php require_once 'footer.php'; ?>
