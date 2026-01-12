<div class="col-lg-3 ">
                <nav class="navbar navbar-expand-lg bg-light rounded border mt-2">
                    <div class="container-fluid">
                        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                            data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar"
                            aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar"
                            aria-labelledby="offcanvasNavbarLabel" style="width:250px">
                            <div class="offcanvas-header">
                                <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Offcanvas</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                                    aria-label="Close"></button>
                            </div>
                            <div class="offcanvas-body">
                                <ul class="navbar-nav nav-pills flex-column justify-content-end flex-grow-1">
                                    <!-- Debug: <?php if (isset($hasil['level'])) { echo 'Level: ' . $hasil['level']; } else { echo 'Level not set'; } ?> -->
                                    <?php if ($_SESSION['username_ramen1'] == 'abc3@abc') { ?>
                                    <li class="nav-item">
                                        <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x']=='home') || !isset($_GET['x']) ? 'active link-light' : 'link-dark' ; ?>" aria-current="page" href="?x=home"><i
                                                class="bi bi-house-door"></i> Dashboard</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link ps-2  <?php echo (isset($_GET['x']) && $_GET['x']=='menu_customer') ? 'active link-light' : 'link-dark' ; ?>" href="?x=menu_customer"><i class="bi bi-shop"></i>
                                            Menu</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link ps-2  <?php echo (isset($_GET['x']) && $_GET['x']=='order') ? 'active link-light' : 'link-dark' ; ?>" href="?x=order"><i class="bi bi-receipt"></i>
                                            Pesanan</a>
                                    </li>
                                    <?php } else { ?>
                                    <li class="nav-item">
                                        <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x']=='home') || !isset($_GET['x']) ? 'active link-light' : 'link-dark' ; ?>" aria-current="page" href="?x=home"><i
                                                class="bi bi-house-door"></i> Dashboard</a>
                                    </li>
                                    
                                    <!-- Management Section -->
                                    <li class="nav-item">
                                        <a class="nav-link ps-2  <?php echo (isset($_GET['x']) && $_GET['x']=='menu') ? 'active link-light' : 'link-dark' ; ?>" href="?x=menu"><i class="bi bi-cup-hot"></i>
                                            Menu Management</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link ps-2  <?php echo (isset($_GET['x']) && $_GET['x']=='menu_customer') ? 'active link-light' : 'link-dark' ; ?>" href="?x=menu_customer"><i class="bi bi-shop"></i>
                                            Menu</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link ps-2  <?php echo (isset($_GET['x']) && $_GET['x']=='stock_management') ? 'active link-light' : 'link-dark' ; ?>" href="?x=stock_management"><i class="bi bi-box"></i>
                                            Stock Management</a>
                                    </li>
                                    
                                    <!-- Order & Customer Section -->
                                    <li class="nav-item">
                                        <a class="nav-link ps-2  <?php echo (isset($_GET['x']) && $_GET['x']=='order_management') ? 'active link-light' : 'link-dark' ; ?>" href="?x=order_management"><i class="bi bi-cart4"></i>
                                            Order Management</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link ps-2  <?php echo (isset($_GET['x']) && $_GET['x']=='order') ? 'active link-light' : 'link-dark' ; ?>" href="?x=order"><i class="bi bi-receipt"></i>
                                            Pesanan</a>
                                    </li>

                                    
                                    <!-- Marketing & Business Section -->
                                    <li class="nav-item">
                                        <a class="nav-link ps-2  <?php echo (isset($_GET['x']) && $_GET['x']=='promo_management') ? 'active link-light' : 'link-dark' ; ?>" href="?x=promo_management"><i class="bi bi-gift"></i>
                                            Promo Management</a>
                                    </li>
                                    
                                    <!-- Analytics & Finance Section -->
                                    <li class="nav-item">
                                        <a class="nav-link ps-2  <?php echo (isset($_GET['x']) && $_GET['x']=='analytics') ? 'active link-light' : 'link-dark' ; ?>" href="?x=analytics"><i class="bi bi-graph-up"></i>
                                            Analytics</a>
                                    </li>
                                    
                                    </li>
                                    
                                    <!-- Admin Section -->
                                    <?php if (isset($hasil['level']) && $hasil['level'] == 1) { ?>
                                    <li class="nav-item">
                                        <a class="nav-link ps-2  <?php echo (isset($_GET['x']) && $_GET['x']=='user') ? 'active link-light' : 'link-dark' ; ?>" href="?x=user"><i
                                                class="bi bi-journal-text"></i>
                                            User</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link ps-2  <?php echo (isset($_GET['x']) && $_GET['x']=='report') ? 'active link-light' : 'link-dark' ; ?>" href="?x=report"><i
                                                class="bi bi-clipboard2-pulse-fill"></i> Report</a>
                                    </li>
                                    <?php } ?>
                                    <?php } ?>

                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>