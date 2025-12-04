<?php
$pageTitle = "Trang chủ - Web bán hàng";
$includeCartScripts = true;
$includeSwiper = true;
$includeTabs = true;
$customCss = "style.css";
$customJs = ['swiper.js', 'tab.js', 'cart.js']; // Đã thêm scripts vào Footer

include '../views/layouts/Head.php';
include '../views/layouts/Header.php';
?>

<div class="container-fluid img">
    <img src="./img/slider_1.webp" alt="Anh" />
</div>
<div class="container text-center mt-5">
    <div class="title">
        <img src="./img/title_base.png" alt="" />
        <p>DANH MỤC SẢN PHẨM</p>
    </div>
</div>
<div class="container mb-5">
    <?php // Đây là nơi Carousel HTML từ index.html sẽ được đặt ?>
    <div id="carouselExampleControls" class="carousel">
        <div class="carousel-inner text-center">
            <div class="carousel-item active">
                <div class="img-wrapper">
                  <a href="/Smoothies.html">
                    <img
                      src="./img/Smoothie/dmsp.webp"
                      class="w-100"
                      alt="danhmucsanpham"
                  /></a>
                </div>
                <h5 class="card-title">Smoothie</h5>
            </div>
            <div class="carousel-item">
                <div class="img-wrapper">
                  <a href="/fruittea.php">
                    <img
                      src="./img/TraHoaQua/dmsp.webp"
                      class="w-100"
                      alt="danhmucsanpham"
                  /></a>
                </div>
                <h5 class="card-title">Trà Hoa Quả</h5>
            </div>
            <div class="carousel-item">
                <div class="img-wrapper">
                  <a href="/hottea.php">
                    <img
                      src="./img/TraNong/dmsp.webp"
                      class="w-100"
                      alt="danhmucsanpham"
                  /></a>
                </div>
                <h5 class="card-title">Trà Nóng</h5>
            </div>
            <div class="carousel-item">
                <div class="img-wrapper">
                  <a href="/cakepage.php">
                    <img
                      src="./img/BanhNgot/dmsp.webp"
                      class="w-100"
                      alt="danhmucsanpham"
                    />
                  </a>
                </div>
                <h5 class="card-title">Bánh Ngọt</h5>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>
<div class="custom-bg">
    <div class="container">
        <div class="row">
          <div class="col-xl-5 col-lg-5 col-12">
            <div class="heading">
              <img
                style="margin-left: 25%; margin-top: 10px"
                src="./img/title_base.png"
                alt=""
              />
              <h2 style="font-weight: bold; font-size: 2rem">
                TẠI SAO CHỌN CHÚNG TÔI
              </h2>
              <p>
                Với những nghệ nhân rang tâm huyết và đội ngũ tài năng cùng
                những câu chuyện trà đầy cảm hứng, ngôi nhà Tea House là không
                gian dành riêng cho những ai trót yêu say đắm hương vị của những
                lá trà tuyệt hảo.
              </p>
            </div>
            <br />
            <div class="serviceprice" style="display: flex">
              <img
                style="object-fit: contain; max-width: 100%; height: auto"
                src="./img/price.webp"
                alt=""
              />
              <div class="price">
                <span class="title_servie">Giá cả phải Chăng</span>
                <span class="content_service">
                  Cam kết chỉ cung cấp cà phê có nguồn gốc được kiểm soát chất
                  lượng
                </span>
              </div>
            </div>
            <div class="servicetea" style="display: flex">
              <img
                style="object-fit: contain; max-width: 100%; height: auto"
                src="./img/tea.webp"
                alt=""
              />
              <div class="tea">
                <span class="title_servie">Hương vị tuyệt hảo</span>
                <span class="content_service">
                  Những đọt trà được lựa chọn cẩn thận ngay từ lúc đang ngâm
                  mình trong sương
                </span>
              </div>
            </div>
            <div class="servicetree" style="display: flex">
              <img
                style="object-fit: contain; max-width: 100%; height: auto"
                src="./img/tree.webp"
                alt=""
              />
              <div class="tree">
                <span class="title_servie">Sản phẩm tự nhiên</span>
                <span class="content_service">
                  Cam kết chỉ cung cấp lá trà có nguồn gốc được kiểm soát chất
                  lượng chặt
                </span>
              </div>
            </div>
          </div>
          <div class="col-xl-7 col-lg-7 col-12">
            <div class="box" style="width: 100%; height: 100%"></div>
          </div>
        </div>
      </div>
    </div>

<div class="container-fluid bg">
    <div class="container text-center">
        <div class="heading_menu">
            <img src="img/title_base.png" alt="tea" />
            <p style="font-weight: bold; font-size: 2em">MENU HÔM NAY</p>
        </div>

        <div class="tab_box">
            <button class="tab_btn active">Trà Nóng</button>
            <button class="tab_btn">Trà Hoa Quả</button>
            <button class="tab_btn">Cafe</button>
            <button class="tab_btn">Bánh Ngọt</button>
        </div>
        <div class="content_box">
            <div class="content active">
                <h2>Trà Nóng</h2>
                <section class="py-5">
                    <div class="container px-4 px-lg-5">
                        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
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
            
            <div class="content">
                <h2>Trà Hoa Quả</h2>
                <section class="py-5">
                    <div class="container px-4 px-lg-5">
                        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                            <?php 
                            // Lấy dữ liệu sản phẩm Trà Hoa Quả
                            $products = [
                                ['name' => 'TRÀ CAM ĐÀO', 'price' => 50000, 'imagePath' => './img/TraHoaQua/tracamdao.webp'],
                                ['name' => 'TRÀ ĐÀO', 'price' => 50000, 'imagePath' => './img/TraHoaQua/tradao.webp'],
                                ['name' => 'TRÀ VẢI', 'price' => 50000, 'imagePath' => './img/TraHoaQua/travai.webp'],
                                ['name' => 'TRÀ VIỆT QUẤT', 'price' => 50000, 'imagePath' => './img/TraHoaQua/travietquat.webp'],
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
            
            <div class="content">
                <h2>Cafe</h2>
                <section class="py-5">
                    <div class="container px-4 px-lg-5">
                        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                            <?php 
                            // Lấy dữ liệu sản phẩm Cafe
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
            
            <div class="content">
                <h2>Bánh Ngọt</h2>
                <section class="py-5">
                    <div class="container px-4 px-lg-5">
                        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                            <?php 
                            // Lấy dữ liệu sản phẩm Bánh Ngọt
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
    </div>
</div>

<section class="timeopen">
    <div class="container text-center">
        <div class="row">
          <div class="col-xl-12 col-lg-12 col-12 timeopen_bg">
            <div class="timetitle">
              <img src="./img/title_base.png" alt="" />
              <p>THỜI GIAN MỞ CỬA</p>
            </div>
            <div class="timeopen_left"></div>
            <div class="timecontent">
              <p>
                Cà phê nhé" - Một lời hẹn rất riêng của người Việt. Một lời ngỏ
                mộc mạc để mình ngồi lại bên nhau và sẻ chia câu chuyện của
                riêng mình.
              </p>
              <span class="time">T2 - T6: 8h30 - 21h30</span>
              <span class="time">T7 - CN: 8h00 - 22h00</span>
              <a href="/booknow.php" class="btn_booknow">Đặt bàn ngay</a>
            </div>
          </div>
        </div>
    </div>
</section>

<?php
include '../views/components/CartModal.php';
include '../views/layouts/Footer.php';
?>