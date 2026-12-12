<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$username = $_SESSION['username'] ?? 'Admin';
?>

<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top py-2 px-3">
    <div class="container-fluid">
        
        <!-- Mobile Sidebar Toggle + Brand -->
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-light btn-sm d-lg-none border" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                <i class="bi bi-list fs-5"></i>
            </button>

            <a class="navbar-brand d-flex align-items-center gap-2 fw-semibold text-dark mb-0" href="/inventory-management/dashboard.php">
                <span class="bg-primary-subtle text-primary rounded-2 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                    <i class="bi bi-box-seam"></i>
                </span>
                <span>Inventory Management</span>
            </a>
        </div>

        <!-- Right Side: Current User & Logout -->
        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="text-muted small d-none d-sm-inline-flex align-items-center gap-1">
                <i class="bi bi-person-circle"></i>
                <span><?php echo htmlspecialchars($username); ?></span>
            </span>

            <a href="/inventory-management/auth/logout.php" class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-1 px-3">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
        </div>

    </div>
</nav>