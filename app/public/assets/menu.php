<?php
$pageTitle = "Thực đơn - Web bán hàng";
$customCss = "menu.css";
$includeCartScripts = true;
$customJs = ['cart.js'];

include '../views/layouts/Head.php';
include '../views/layouts/Header.php';
?>

<div class="container-fluid bg">
    <hr />
    <p style="margin-left: 6%">
        Trang chủ / <span style="color: #4d8a54">Thực đơn</span>
    </p>
    <div class="container text-center">
        <div class="menu_title">
            <img src="./img/title_base.png" alt="" />
            <h2>CAFE</h2>
            <p>
                Với những nghệ nhân rang tâm huyết và đội ngũ Barista tài năng cùng
                những câu chuyện cà phê đầy cảm hứng, ngôi nhà Tea House là không
                gian dành cho những ai trót yêu say đắm hương vị của những hạt cà
                phê tuyệt hảo.
            </p>
        </div>
        <section class="py-5">
            <div class="container px-4 px-lg-5">
                <h2>Bánh ngọt</h2>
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
    <div class="container text-center">
        <div class="menu_title">
            <img src="./img/title_base.png" alt="" />
            <h2>TRÀ NÓNG</h2>
            <p>
                Hương vị tự nhiên, thơm ngon của Trà Việt với phong cách hiện đại
                tại Tea House sẽ giúp bạn gợi mở vị giác của bản thân và tận hưởng
                một cảm giác thật khoan khoái, tươi mới.
            </p>
        </div>
         <section class="py-5">
            <div class="container px-4 px-lg-5">
              
                <div
                    class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center"
                >
                    <?php 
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
    <div class="container text-center">
        <div class="menu_title">
            <img src="./img/title_base.png" alt="" />
            <h2>BÁNH NGỌT</h2>
            <p>
                Với những nghệ nhân rang tâm huyết và đội ngũ Barista tài năng cùng
                những câu chuyện cà phê đầy cảm hứng, ngôi nhà Tea House là không
                gian dành cho những ai trót yêu say đắm hương vị của những hạt cà
                phê tuyệt hảo.
            </p>
        </div>
        <section class="py-5">
            <div class="container px-4 px-lg-5">
                
                <div
                    class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center"
                >
                    <?php 
                    $products = [
                        ['name' => 'BÁNH CÀ PHÊ', 'price' => 50000, 'imagePath' => './img/BanhNgot/banh1.webp'],
                        ['name' => 'TIRAMISU', 'price' => 50000, 'imagePath' => './img/BanhNgot/banh2.webp'],
                        ['name' => 'CARAMEL PHÔ MAI', 'price' => 50000, 'imagePath' => './img/BanhNgot/banh3.webp'],
                        ['name' => 'BÁNH SỮA BẮP', 'price' => 50000, 'imagePath' => './img/BanhNgot/banh4.webp'],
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