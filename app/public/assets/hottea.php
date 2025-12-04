<?php
$pageTitle = "Trà Nóng - Web bán hàng";
$customCss = "product.css";
$includeCartScripts = true;

include '../views/layouts/Head.php';
include '../views/layouts/Header.php';
?>

<div class="container-fluid bg-light">
    <div class="container">
        <hr />
        <p style="margin-left: 4%">
            Trang chủ / <span style="color: #4d8a54">Trà nóng</span>
        </p>

        <section class="py-5">
            <div class="container px-4 px-lg-5">
                <h2>Trà nóng</h2>
                <div
                    class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center"
                >
                    <?php 
                    // Lấy dữ liệu sản phẩm Trà Nóng
                    $products = [
                        ['name' => 'TRÀ CHANH', 'price' => 50000, 'imagePath' => './img/TraNong/trachanh.webp'],
                        ['name' => 'TRÀ DÂU', 'price' => 50000, 'imagePath' => './img/TraNong/tradau.webp'],
                        ['name' => 'TRÀ VẢI', 'price' => 50000, 'imagePath' => './img/TraNong/travai.webp'],
                        ['name' => 'TRÀ TÁO', 'price' => 50000, 'imagePath' => './img/TraNong/trâto.webp'],
                    ];
                    foreach ($products as $product) {
                        $name = $product['name'];
                        $price = $product['price'];
                        $imagePath = $product['imagePath'];
                        include '../views/components/ProductCard.php';
                    }
                    ?>
                </div>
            </div>
        </section>
    </div>
</div>

<?php
include '../views/components/CartModal.php';
include '../views/layouts/Footer.php';
?>