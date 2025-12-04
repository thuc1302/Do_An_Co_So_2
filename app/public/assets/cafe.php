<?php
$pageTitle = "Cafe - Web bán hàng";
$customCss = "product.css";
$includeCartScripts = true;
$customJs = ['cart.js'];

include '../views/layouts/Head.php';
include '../views/layouts/Header.php';
?>

<div class="container-fluid bg-light">
    <div class="container">
        <hr />
        <p style="margin-left: 4%">
            Trang chủ / <span style="color: #4d8a54">Cafe</span>
        </p>

        <section class="py-5">
            <div class="container px-4 px-lg-5">
                <h2>Cafe</h2>
                <div
                    class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center"
                >
                    <?php 
                    $products = [
                        ['name' => 'CAPPUCCINO', 'price' => 40000, 'imagePath' => './img/CaPhe/cappuccino.webp'],
                        ['name' => 'CARAMEL', 'price' => 50000, 'imagePath' => './img/CaPhe/caramel.webp'],
                        ['name' => 'ESPRESSO', 'price' => 50000, 'imagePath' => './img/CaPhe/espresso.webp'],
                        ['name' => 'LATTE', 'price' => 50000, 'imagePath' => './img/CaPhe/Latte.webp'],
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