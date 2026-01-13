<div class="card">
    <a href="<?= BASE_URL ?>?act=detail&id=<?=$id?>">
        <img src="<?= $product['image'] ?>" alt="">
    </a>
    <h3><?= $product['name'] ?></h3>
    <p><?= number_format($product['price'], 0, ',', '.') ?>₫</p>
    <button onclick="addToCart(<?= $product['id'] ?>)">CHỌN MUA</button>
</div>

<script>
function addToCart(productId) {
    fetch('<?= BASE_URL ?>?act=addtocart', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'productid=' + productId + '&quantity=1'
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
       
    });
}
</script>
