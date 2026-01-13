<?php
require_once 'header.php';
?>
<main>
    <div class="container">
        <section class="main">
            <div class="grid-cols-2">
                <div class="product-image">
                    <img src="<?= $image ?>">
                </div>
                <div class="product-details">
                    <div class="name">
                        <h1><?=$name?></h1>
                    </div>
                    <div class="quantity-addcart">
                            <form onsubmit="onSubmitForm(event)">
                                <div class="quantity">
                                    <button type="button" class="btn-decrease">-</button>
                                    <input type="number" name="quantity" class="quantity-input" value="1" min="1">
                                    <input type="hidden" name="productid" value="<?= $id ?>">
                                    <button type="button" class="btn-increase">+</button>
                                </div>
                                <button type="submit" class="btn-add-to-cart">THÊM VÀO GIỎ</button>
                            </form>
                        </div>
                    <div class="id">Mã sản phẩm: <?=$id?></div>
                    <div class="price">Giá: <?=number_format($price, 0, ',', '.') ?>₫</div>
                    <div class="description"><?=$description?></div>
                    <div class="description1"><?=$description1?></div>
                    <div class="description2"><?=$description2?></div>
                    <div class="description3"><?=$description3?></div>
                    
                </div>
            </div>
           </section>
    </div>
</main>
<script>
const onSubmitForm = async (event) => {
    event.preventDefault();
    const quantity = document.querySelector('input[name="quantity"]').value;
    const productid = document.querySelector('input[name="productid"]').value;
    const productdata = new FormData();
    productdata.append('quantity', quantity);
    productdata.append('productid', productid);

    const cart = document.getElementById('cart');
    const cartul = document.querySelector('.cart ul');

    try {
        const response = await fetch('<?= BASE_URL?>?act=addtocart', {
            method: 'POST',
            body: productdata
        });
        const data = await response.json();
        if (data.status) {
            cart.classList.add('active');
            let li = '';
            for (let item of data.data) {
                li += `<li>
                  <img src="${item.image}" alt="${item.name}">

                    <div>
                        <h5>${item.name}</h5>
                        <p>Giá: ${Number(item.price).toLocaleString('vi-VN')}₫</p>
                        <span>Số lượng: ${item.quantity}</span>
                    </div>
                </li>`;
            }
            cartul.innerHTML = li;
        }
        alert(data.message);
    } catch (error) {
        console.error(error);
    }

}

// Xử lý nút tăng giảm số lượng
document.addEventListener('DOMContentLoaded', () => {
    const inputQuantity = document.querySelector('.quantity-input');
    const btnIncrease = document.querySelector('.btn-increase');
    const btnDecrease = document.querySelector('.btn-decrease');

    btnIncrease.addEventListener('click', () => {
        let currentValue = parseInt(inputQuantity.value) || 1;
        inputQuantity.value = currentValue + 1;
    });

    btnDecrease.addEventListener('click', () => {
        let currentValue = parseInt(inputQuantity.value) || 1;
        if (currentValue > 1) {
            inputQuantity.value = currentValue - 1;
        }
    });
});

</script>

<?php
require_once 'footer.php';
?>