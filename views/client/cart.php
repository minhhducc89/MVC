<?php
$cartmodel = new CartModel();
$userId = $_SESSION['user']['id'] ?? 0;
$result = $cartmodel->getAllProductInCart($userId);
?>
<div class="cart" id="cart">
    <button onclick="closeCart()">Close</button>
    <ul>
        <?php foreach ($result as $value): ?>
            <li>
                <img src="<?= htmlspecialchars($value['image']) ?>" alt="<?= htmlspecialchars($value['name']) ?>">
                <div>
                    <h5><?= htmlspecialchars($value['name']) ?></h5>
                    <p>Giá: <?= number_format($value['price'], 0, ',', '.') ?>₫</p>
                    <span>Số lượng: <?= htmlspecialchars($value['quantity']) ?></span>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
<script>
const closeCart = () => {
    document.getElementById('cart').classList.remove('active');
}
</script>
