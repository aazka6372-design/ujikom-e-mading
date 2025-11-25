<?php 
session_start(); 
include 'config.php';

// Ambil artikel published untuk trending
$trending_articles = mysqli_query($conn, "SELECT a.*, k.nama_kategori, u.nama FROM artikel a 
                                          JOIN kategori k ON a.id_kategori = k.id_kategori 
                                          JOIN user u ON a.id_user = u.id_user 
                                          WHERE a.status = 'published' 
                                          ORDER BY a.created_at DESC LIMIT 6");

// Ambil artikel untuk weekly news
$weekly_articles = mysqli_query($conn, "SELECT a.*, k.nama_kategori FROM artikel a 
                                       JOIN kategori k ON a.id_kategori = k.id_kategori 
                                       WHERE a.status = 'published' 
                                       ORDER BY a.created_at DESC LIMIT 4");

// Ambil artikel untuk what's new berdasarkan kategori
$whats_new_articles = mysqli_query($conn, "SELECT a.*, k.nama_kategori FROM artikel a 
                                          JOIN kategori k ON a.id_kategori = k.id_kategori 
                                          WHERE a.status = 'published' 
                                          ORDER BY a.created_at DESC LIMIT 8");

// Ambil kategori untuk filter
$categories = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori");
?>
<!doctype html>
<html class="no-js" lang="zxx">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>syalsan.ujikom </title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="manifest" href="site.webmanifest">
		<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

		<!-- CSS here -->
            <link rel="stylesheet" href="assets/css/bootstrap.min.css">
            <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
            <link rel="stylesheet" href="assets/css/ticker-style.css">
            <link rel="stylesheet" href="assets/css/flaticon.css">
            <link rel="stylesheet" href="assets/css/slicknav.css">
            <link rel="stylesheet" href="assets/css/animate.min.css">
            <link rel="stylesheet" href="assets/css/magnific-popup.css">
            <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
            <link rel="stylesheet" href="assets/css/themify-icons.css">
            <link rel="stylesheet" href="assets/css/slick.css">
            <link rel="stylesheet" href="assets/css/nice-select.css">
            <link rel="stylesheet" href="assets/css/style.css">
            <link rel="stylesheet" href="assets/css/custom-menu.css">
            <link rel="stylesheet" href="assets/css/animations.css">
            <link rel="stylesheet" href="assets/css/header-fix.css">
            <link rel="stylesheet" href="assets/css/trending-fix.css">
            <link rel="stylesheet" href="assets/css/color-reset.css">
            <link rel="stylesheet" href="assets/css/category-colors.css">
            <link rel="stylesheet" href="assets/css/selamat-datang-fix.css">
            <link rel="stylesheet" href="debug-selamat-datang.css">
   </head>

   <body>
       
    <!-- Preloader Start -->
    <!-- <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="preloader-circle"></div>
                <div class="preloader-img pere-text">
                    <img src="assets/img/logo/logo.png" alt="">
                </div>
            </div>
        </div>
    </div> -->
    <!-- Preloader Start -->

     <?php include 'partials/header.php';?>


    <main>
    
    <!-- SELAMAT DATANG SECTION - FORCED DISPLAY -->
    <div style="background: #ffffff; padding: 20px 0; border-bottom: 1px solid #eee;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div style="display: flex; align-items: center; padding: 20px 0;">
                        <div style="display: inline-block; background: #ff0b0b; color: #ffffff; padding: 11px 20px; border-radius: 5px; font-size: 14px; font-weight: 500; text-transform: uppercase; min-width: 146px; text-align: center; margin-right: 20px; font-family: 'Roboto', sans-serif;">SELAMAT DATANG</div>
                        <div class="trending-animated" style="flex: 1;">
                            <ul id="js-news" class="js-hidden" style="margin: 0; padding: 0;">
                                <li class="news-item">Smk_baktinusantara666</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Trending Area Start -->
    <div class="trending-area fix">
        <div class="container">
            <div class="trending-main">
                <div class="row">
                    <div class="col-lg-12">
                        <!-- Trending title section removed since we moved it above -->
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-8">
                        <?php 
                        $trending_array = [];
                        while($row = mysqli_fetch_assoc($trending_articles)) {
                            $trending_array[] = $row;
                        }
                        ?>
                        <!-- Trending Top -->
                        <?php if(isset($trending_array[0])): ?>
                        <div class="trending-top mb-30 animate-fadeInUp animate-delay-1">
                            <div class="trend-top-img card-animated">
                                <img src="<?= $trending_array[0]['foto'] ? 'uploads/'.$trending_array[0]['foto'] : 'assets/img/trending/bn.jpg' ?>" alt="">
                                <div class="trend-top-cap">
                                    <span><?= $trending_array[0]['nama_kategori'] ?></span>
                                    <h2><a href="article.php?id=<?= $trending_array[0]['id_artikel'] ?>"><?= $trending_array[0]['judul'] ?></a></h2>
                                    <?php if(isset($_SESSION['logged_in'])): 
                                        $like_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM likes WHERE id_artikel = {$trending_array[0]['id_artikel']}"))['total'];
                                        $user_liked = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as liked FROM likes WHERE id_artikel = {$trending_array[0]['id_artikel']} AND id_user = {$_SESSION['user_id']}"))['liked'];
                                        $comment_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM komentar WHERE id_artikel = {$trending_array[0]['id_artikel']}"))['total'];
                                    ?>
                                    <div class="article-actions mt-3">
                                        <button class="btn-like" data-article="<?= $trending_array[0]['id_artikel'] ?>" style="background:none;border:none;color:#fff;margin-right:15px;">
                                            <i class="fas fa-heart <?= $user_liked ? 'text-danger' : '' ?>"></i> <?= $like_count ?>
                                        </button>
                                        <a href="article.php?id=<?= $trending_array[0]['id_artikel'] ?>#comments" style="color:#fff;text-decoration:none;">
                                            <i class="fas fa-comment"></i> <?= $comment_count ?>
                                        </a>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <!-- Trending Bottom -->
                        <div class="trending-bottom">
                            <div class="row">
                                <?php 
                                $colors = ['color1', 'color2', 'color3'];
                                for($i = 1; $i <= 3 && isset($trending_array[$i]); $i++): 
                                ?>
                                <div class="col-lg-4 animate-fadeInUp animate-delay-<?= $i + 1 ?>">
                                    <div class="single-bottom mb-35 card-animated hover-lift">
                                        <div class="trend-bottom-img mb-30">
                                            <img src="<?= $trending_array[$i]['foto'] ? 'uploads/'.$trending_array[$i]['foto'] : 'assets/img/trending/trending_bottom1.jpg' ?>" alt="">
                                        </div>
                                        <div class="trend-bottom-cap">
                                            <span class="<?= $colors[$i-1] ?>"><?= $trending_array[$i]['nama_kategori'] ?></span>
                                            <h4><a href="article.php?id=<?= $trending_array[$i]['id_artikel'] ?>"><?= substr($trending_array[$i]['judul'], 0, 50) ?>...</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <?php endfor; ?>
                            </div>

                        </div>
                    </div>
                    <!-- Riht content -->
                    <div class="col-lg-4">
                        <?php 
                        $right_colors = ['color1', 'color3', 'color2', 'color4', 'color1'];
                        for($i = 4; $i <= 5 && isset($trending_array[$i]); $i++): 
                        ?>
                        <div class="trand-right-single d-flex animate-fadeInRight animate-delay-<?= $i - 3 ?> hover-scale">
                            <div class="trand-right-img">
                                <img src="<?= $trending_array[$i]['foto'] ? 'uploads/'.$trending_array[$i]['foto'] : 'assets/img/trending/right1.jpg' ?>" alt="">
                            </div>
                            <div class="trand-right-cap">
                                <span class="<?= $right_colors[$i-4] ?>"><?= $trending_array[$i]['nama_kategori'] ?></span>
                                <h4><a href="article.php?id=<?= $trending_array[$i]['id_artikel'] ?>"><?= substr($trending_array[$i]['judul'], 0, 40) ?>...</a></h4>
                            </div>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Trending Area End -->
    <!--   Weekly-News start -->
    <div class="weekly-news-area pt-50">
        <div class="container">
           <div class="weekly-wrapper">
                <!-- section Tittle -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-tittle mb-30">
                            <h3>BAKNUS666_News</h3>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="weekly-news-active dot-style d-flex dot-style">
                            <?php while($article = mysqli_fetch_assoc($weekly_articles)): ?>
                            <div class="weekly-single card-animated hover-lift">
                                <div class="weekly-img">
                                    <img src="<?= $article['foto'] ? 'uploads/'.$article['foto'] : 'assets/img/news/weeklyNews2.jpg' ?>" alt="">
                                </div>
                                <div class="weekly-caption">
                                    <span class="color1"><?= $article['nama_kategori'] ?></span>
                                    <h4><a href="article.php?id=<?= $article['id_artikel'] ?>"><?= $article['judul'] ?></a></h4>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
           </div>
        </div>
    </div>           
    <!-- End Weekly-News -->
    <!-- Whats New Start -->
    <section class="whats-news-area pt-50 pb-20">
        <div class="container">
            <div class="row">
            <div class="col-lg-8">
                <div class="row d-flex justify-content-between">
                    <div class="col-lg-3 col-md-3">
                        <div class="section-tittle mb-30">
                            <h3>BAKNUS666_News</h3>
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-9">
                        <div class="properties__button">
                            <!--Nav Button  -->                                            
                            <nav>                                                                     
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                    <a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">All</a>
                                    <?php 
                                    mysqli_data_seek($categories, 0);
                                    while($cat = mysqli_fetch_assoc($categories)): 
                                    ?>
                                    <a class="nav-item nav-link" id="nav-<?= $cat['id_kategori'] ?>-tab" data-toggle="tab" href="#nav-<?= $cat['id_kategori'] ?>" role="tab" aria-controls="nav-<?= $cat['id_kategori'] ?>" aria-selected="false"><?= $cat['nama_kategori'] ?></a>
                                    <?php endwhile; ?>
                                </div>
                            </nav>
                            <!--End Nav Button  -->
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <!-- Nav Card -->
                        <div class="tab-content" id="nav-tabContent">
                            <!-- card one -->
                            <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">           
                                <div class="whats-news-caption">
                                    <div class="row">
                                        <?php 
                                        mysqli_data_seek($whats_new_articles, 0);
                                        while($article = mysqli_fetch_assoc($whats_new_articles)): 
                                        ?>
                                        <div class="col-lg-6 col-md-6">
                                            <div class="single-what-news mb-100">
                                                <div class="what-img">
                                                    <img src="<?= $article['foto'] ? 'uploads/'.$article['foto'] : 'assets/img/news/whatNews1.jpg' ?>" alt="">
                                                </div>
                                                <div class="what-cap">
                                                    <span class="color1"><?= $article['nama_kategori'] ?></span>
                                                    <h4><a href="article.php?id=<?= $article['id_artikel'] ?>"><?= $article['judul'] ?></a></h4>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endwhile; ?>
                                    </div>
                                </div>
                            </div>
                            <!-- Card two -->
                            <?php 
                            mysqli_data_seek($categories, 0);
                            while($cat = mysqli_fetch_assoc($categories)): 
                                $cat_articles = mysqli_query($conn, "SELECT a.*, k.nama_kategori FROM artikel a 
                                                                     JOIN kategori k ON a.id_kategori = k.id_kategori 
                                                                     WHERE a.status = 'published' AND a.id_kategori = {$cat['id_kategori']}
                                                                     ORDER BY a.created_at DESC LIMIT 8");
                            ?>
                            <div class="tab-pane fade" id="nav-<?= $cat['id_kategori'] ?>" role="tabpanel" aria-labelledby="nav-<?= $cat['id_kategori'] ?>-tab">
                                <div class="whats-news-caption">
                                    <div class="row">
                                        <?php while($article = mysqli_fetch_assoc($cat_articles)): ?>
                                        <div class="col-lg-6 col-md-6">
                                            <div class="single-what-news mb-100">
                                                <div class="what-img">
                                                    <img src="<?= $article['foto'] ? 'uploads/'.$article['foto'] : 'assets/img/news/whatNews1.jpg' ?>" alt="">
                                                </div>
                                                <div class="what-cap">
                                                    <span class="color1"><?= $article['nama_kategori'] ?></span>
                                                    <h4><a href="article.php?id=<?= $article['id_artikel'] ?>"><?= $article['judul'] ?></a></h4>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endwhile; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    <!-- End Nav Card -->
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="news-poster d-none d-lg-block">
                    <img src="assets/img/news/news_card.jpg" alt="">
                </div>
            </div>
            </div>
        </div>
    </section>
    <!-- Whats New End -->
    </main>
    
  <?php include 'partials/footer.php';?>
   
	<!-- JS here -->
	
		<!-- All JS Custom Plugins Link Here here -->
        <script src="./assets/js/vendor/modernizr-3.5.0.min.js"></script>
		<!-- Jquery, Popper, Bootstrap -->
		<script src="./assets/js/vendor/jquery-1.12.4.min.js"></script>
        <script src="./assets/js/popper.min.js"></script>
        <script src="./assets/js/bootstrap.min.js"></script>
	    <!-- Jquery Mobile Menu -->
        <script src="./assets/js/jquery.slicknav.min.js"></script>

		<!-- Jquery Slick , Owl-Carousel Plugins -->
        <script src="./assets/js/owl.carousel.min.js"></script>
        <script src="./assets/js/slick.min.js"></script>
        <!-- Date Picker -->
        <script src="./assets/js/gijgo.min.js"></script>
		<!-- One Page, Animated-HeadLin -->
        <script src="./assets/js/wow.min.js"></script>
		<script src="./assets/js/animated.headline.js"></script>
        <script src="./assets/js/jquery.magnific-popup.js"></script>

        <!-- Breaking New Pluging -->
        <script src="./assets/js/jquery.ticker.js"></script>
        <script src="./assets/js/site.js"></script>

		<!-- Scrollup, nice-select, sticky -->
        <script src="./assets/js/jquery.scrollUp.min.js"></script>
        <script src="./assets/js/jquery.nice-select.min.js"></script>
		<script src="./assets/js/jquery.sticky.js"></script>
        
        <!-- contact js -->
        <script src="./assets/js/contact.js"></script>
        <script src="./assets/js/jquery.form.js"></script>
        <script src="./assets/js/jquery.validate.min.js"></script>
        <script src="./assets/js/mail-script.js"></script>
        <script src="./assets/js/jquery.ajaxchimp.min.js"></script>
        
		<!-- Jquery Plugins, main Jquery -->	
        <script src="./assets/js/plugins.js"></script>
        <script src="./assets/js/main.js"></script>
        <script src="./assets/js/custom-menu.js"></script>
        <script src="./assets/js/animations.js"></script>
        
        <!-- Like functionality -->
        <script>
        $(document).ready(function() {
            // Force show Selamat Datang
            $('.trending-tittle strong').css({
                'display': 'inline-block !important',
                'background': '#ff0b0b !important',
                'color': '#ffffff !important',
                'visibility': 'visible !important',
                'opacity': '1 !important',
                'z-index': '9999 !important'
            }).show();
            
            // Make sure it's visible after any animations
            setTimeout(function() {
                $('.trending-tittle strong').css({
                    'display': 'inline-block !important',
                    'visibility': 'visible !important',
                    'opacity': '1 !important'
                }).show();
            }, 1000);
            
            $('.btn-like').click(function() {
                var articleId = $(this).data('article');
                var button = $(this);
                
                $.ajax({
                    url: 'like_article_ajax.php',
                    method: 'POST',
                    data: { id_artikel: articleId },
                    dataType: 'json',
                    success: function(response) {
                        if(response.success) {
                            button.find('i').toggleClass('text-danger');
                            button.html('<i class="fas fa-heart ' + (response.liked ? 'text-danger' : '') + '\"></i> ' + response.like_count);
                        } else {
                            alert('Silakan login terlebih dahulu');
                        }
                    }
                });
            });
        });
        </script>
        
        <style>
        .article-actions {
            margin-top: 10px;
        }
        .btn-like:hover {
            opacity: 0.8;
            cursor: pointer;
        }
        .btn-like i {
            transition: all 0.3s ease;
        }
        
        /* Fix untuk tulisan Selamat Datang */
        .trending-tittle strong {
            background: #ff0b0b !important;
            color: #ffffff !important;
            -webkit-text-fill-color: #ffffff !important;
            text-shadow: none !important;
            opacity: 1 !important;
        }
        </style>
        
    </body>
</html>
