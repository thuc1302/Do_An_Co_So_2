<footer>
        <div
            class="container-fluid bg-dark"
            style="color: white; margin-top: 20px"
        >
            <div class="container p-5">
                <div class="row">
                    <div class="col-4 col-lg-4 col-md-12 col-12">
                        <div class="logo_footer">
                            <img src="./img/logo.webp" alt="" />
                        </div>
                        <p class="sum_footer">
                            Chúng tôi mong muốn Tea House sẽ trở thành “Nhà Trà", nơi mọi
                            người xích lại gần nhau và tìm thấy niềm vui, sự sẻ chia thân
                            tình bên những tách cà phê đượm hương, chất lượng.
                        </p>
                    </div>
                    <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4 col-fix">
                        <div class="widget-ft">
                            <h4 class="title_menu">LIÊN HỆ CHÚNG TÔI</h4>
                            <div class="time_work">
                                <div class="content_contact">
                                    <i class="fa-solid fa-location-dot"></i>
                                    <span> <b>Địa chỉ :</b>VKU </span>
                                </div>
                                <div class="content_contact">
                                    <i class="fa-solid fa-phone"></i>
                                    <span>
                                        <b>Hotline đặt bàn: </b>
                                        1900 6750
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4 col-fix">
                        <div class="widget-ft">
                            <h4 class="title_menu">ĐĂNG KÝ NHẬN KHUYẾN MÃI</h4>
                            <div class="time_work">
                                <p>
                                    Đừng bỏ lỡ những sản phẩm và chương trình khuyến mãi hấp dẫn
                                </p>
                                <form action="">
                                    <div class="input-group">
                                        <input
                                            type="email"
                                            placeholder="Email của bạn "
                                            required
                                        />
                                        <span class="input-group-append subscribe">
                                            <button class="btn btn-success">Đăng ký</button>
                                        </span>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="/assets/Js/index.js"></script>
    <?php
    // In các scripts tùy chỉnh nếu có
    if (!empty($customJs) && is_array($customJs)) {
        foreach ($customJs as $script) {
            echo "<script src=\"/assets/Js/{$script}\"></script>";
        }
    }
    ?>

    <?php if ($includeCartScripts ?? false): ?>
    <script src="/assets/Js/cart.js"></script>
    <?php endif; ?>
    
    <?php if ($includeSwiper ?? false): ?>
    <script src="/assets/Js/swiper.js"></script>
    <?php endif; ?>
    <?php if ($includeTabs ?? false): ?>
    <script src="/assets/Js/tab.js"></script>
    <?php endif; ?>

  </body>
</html>