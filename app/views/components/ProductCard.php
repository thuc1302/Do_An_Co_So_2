<?php
// ProductCard.php: Component hiển thị một thẻ sản phẩm
// Biến đầu vào: $name, $price, $imagePath

$formattedPrice = number_format($price, 0, ',', '.') . 'đ';
?>
<div
    class="col mb-5 product"
    data-product-name="<?php echo htmlspecialchars($name); ?>"
    data-product-price="<?php echo htmlspecialchars($price); ?>"
    data-product-image="<?php echo htmlspecialchars($imagePath); ?>"
>
    <div class="card h-100">
        <img
            class="card-img-top"
            src="<?php echo htmlspecialchars($imagePath); ?>"
            alt="<?php echo htmlspecialchars($name); ?>"
        />
        <div class="card-body p-4">
            <div class="text-center">
                <h5 class="fw-bolder"><?php echo htmlspecialchars($name); ?></h5>
                <span>Giá : <?php echo $formattedPrice; ?></span>
            </div>
        </div>
        <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
            <div class="text-center">
                <a
                    href="#"
                    class="btn btn-outline-dark mt-auto btn-add-to-cart"
                    >Thêm vào giỏ hàng</a
                >
            </div>
        </div>
    </div>
</div>