<?php
include_once(DIR_URL . "auth/auth_check.php");
?>
<!-- Navbar Start -->
<nav class="navbar navbar-expand-lg fixed-top top-navbar">
    <div class="container-fluid px-3">
        <button class="navbar-toggler border-0 shadow-none me-2" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#offcanvasExample" aria-controls="offcanvasExample" aria-label="Open navigation">
            <i class="fa-solid fa-bars fs-5"></i>
        </button>

        <a class="navbar-brand brand-link d-flex align-items-center gap-2 fw-bold" href="<?php echo BASE_URL ?>dashboard.php">
            <span class="brand-mark"><i class="fa-solid fa-book-open"></i></span>
            <span>LMS Library</span>
        </a>

        <div class="d-none d-md-block ms-auto me-3">
            <div class="input-group nav-search">
                <span class="input-group-text bg-white border-end-0">
                    <i class="fa-solid fa-magnifying-glass text-secondary"></i>
                </span>
                <input type="text" class="form-control border-start-0" placeholder="Quick search" disabled>
            </div>
        </div>

        <ul class="navbar-nav mb-2 mb-lg-0">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="<?php echo BASE_URL; ?>assets/image/User.png" alt="Admin" class="user-icon">
                    <span><?php echo htmlspecialchars(getUserName() ?? 'Admin'); ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li>
                        <h6 class="dropdown-header">
                            <?php echo htmlspecialchars(getUserEmail() ?? ''); ?>
                        </h6>
                    </li>
                    <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>auth/profile.php"><i class="fa-solid fa-user me-2"></i>My Profile</a></li>
                    <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>auth/profile.php#change-password"><i class="fa-solid fa-key me-2"></i>Change Password</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item text-danger" href="<?php echo BASE_URL; ?>auth/logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a></li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
<!-- Navbar End -->