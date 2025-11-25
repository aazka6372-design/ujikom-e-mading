<?php 
if(!isset($conn)) {
    $config_path = __DIR__ . '/../config.php';
    if(file_exists($config_path)) {
        include_once $config_path;
    } else {
        // Jika dipanggil dari root folder
        include_once 'config.php';
    }
}
?>
    <!-- Custom Header Fix CSS -->
    <link rel="stylesheet" href="assets/css/header-fix.css">
    <link rel="stylesheet" href="assets/css/category-colors.css">
    
    <header>
        <!-- Header Start -->
       <div class="header-area">
            <div class="main-header ">
                <div class="header-top black-bg d-none d-md-block">
                   <div class="container">
                       <div class="col-xl-12">
                            <div class="row d-flex justify-content-between align-items-center">
                                <div class="header-info-left">
                                    <ul>     
                                        <li><img src="assets/img/icon/header_icon1.png" alt="">34ºc, Sunny </li>
                                        <li><img src="assets/img/icon/header_icon1.png" alt=""><?= date('l, jS F, Y') ?></li>
                                    </ul>
                                </div>
                                <div class="header-info-right">
                                    <ul class="header-social">    
                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        <li><a href="#"><i class="fab fa-facebook"></i></a></li>
                                       <li> <a href="#"><i class="fab fa-youtube"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                       </div>
                   </div>
                </div>
                <div class="header-mid d-none d-md-block">
                   <div class="container">
                        <div class="row d-flex align-items-center">
                            <!-- Logo -->
                            <div class="col-xl-3 col-lg-3 col-md-3">
                                <div class="logo">
                                    <a href="index.php"><img src="assets/img/logo/bn_news.png" alt="E-Salsan SMK Bakti Nusantara"></a>
                                </div>
                            </div>
                           
                        </div>
                   </div>
                </div>
               <div class="header-bottom header-sticky">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-xl-10 col-lg-10 col-md-12 header-flex">
                                <!-- sticky -->
                                    <div class="sticky-logo">
                                        <a href="index.php"><img src="assets/img/logo/bn_news.png" alt="E-Salsan SMK Bakti Nusantara"></a>
                                    </div>
                                <!-- Main-menu -->
                                <div class="main-menu d-none d-md-block">
                                    <nav>                  
                                        <ul id="navigation">    
                                            <li><a href="index.php">beranda</a></li>
                                            <li><a href="categori_new.php">Artikel</a></li>
                                            <?php if(isset($_SESSION['logged_in'])): ?>
                                                <?php 
                                                $unread_notif = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM notifikasi WHERE id_user = {$_SESSION['user_id']} AND is_read = 0"))['total'];
                                                ?>
                                                <li><a href="dashboard/<?= $_SESSION['role'] ?>.php">Dashboard</a></li>
                                                
                                                <?php if($_SESSION['role'] == 'admin'): ?>
                                                    <li><a href="#">Admin <i class="fas fa-chevron-down"></i></a>
                                                        <ul class="submenu admin-menu">
                                                            <li><a href="dashboard/manage_users.php"><i class="fas fa-users"></i> Kelola User</a></li>
                                                            <li><a href="dashboard/manage_categories.php"><i class="fas fa-tags"></i> Kelola Kategori</a></li>
                                                            <li><a href="dashboard/manage_articles.php"><i class="fas fa-newspaper"></i> Kelola Artikel</a></li>
                                                            <li><a href="dashboard/reports.php"><i class="fas fa-chart-bar"></i> Laporan</a></li>
                                                            <li><a href="dashboard/analytics.php"><i class="fas fa-analytics"></i> Analytics</a></li>
                                                        </ul>
                                                    </li>
                                                <?php elseif($_SESSION['role'] == 'guru'): ?>
                                                    <li><a href="#">Guru <i class="fas fa-chevron-down"></i></a>
                                                        <ul class="submenu guru-menu">
                                                            <li><a href="dashboard/create_article.php"><i class="fas fa-pen"></i> Tulis Artikel</a></li>
                                                            <li><a href="dashboard/user_statistics.php"><i class="fas fa-chart-line"></i> Statistik Saya</a></li>
                                                            <li><a href="dashboard/guru.php"><i class="fas fa-list"></i> Artikel Saya</a></li>
                                                        </ul>
                                                    </li>
                                                <?php elseif($_SESSION['role'] == 'siswa'): ?>
                                                    <li><a href="#">Siswa <i class="fas fa-chevron-down"></i></a>
                                                        <ul class="submenu siswa-menu">
                                                            <li><a href="dashboard/create_article.php"><i class="fas fa-pen"></i> Tulis Artikel</a></li>
                                                            <li><a href="dashboard/user_statistics.php"><i class="fas fa-chart-line"></i> Statistik Saya</a></li>
                                                            <li><a href="dashboard/siswa.php"><i class="fas fa-list"></i> Artikel Saya</a></li>
                                                        </ul>
                                                    </li>
                                                <?php endif; ?>
                                                
                                                <li><a href="notifications.php"><i class="fas fa-bell"></i> Notifikasi <?= $unread_notif > 0 ? "<span class='notification-badge'>$unread_notif</span>" : '' ?></a></li>
                                                <li><a href="logout.php">Logout (<?= $_SESSION['nama'] ?>)</a></li>
                                            <?php else: ?>
                                                <li><a href="login.php">Login</a></li>
                                            <?php endif; ?>
                                            <li><a href="contact.php">Contact</a></li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>             
                            <div class="col-xl-2 col-lg-2 col-md-4">
                                <div class="header-right-btn f-right d-none d-lg-block">
                                    <i class="fas fa-search special-tag"></i>
                                    <div class="search-box">
                                        <form action="search.php" method="GET">
                                            <input type="text" name="q" placeholder="Cari artikel..." required>
                                            <button type="submit" style="display: none;"></button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- Mobile Menu -->
                            <div class="col-12">
                                <div class="mobile_menu d-block d-md-none"></div>
                            </div>
                        </div>
                    </div>
               </div>
            </div>
       </div>
        <!-- Header End -->
    </header>