<?php
$current_uri = $_SERVER['REQUEST_URI'];
?>

<div class="bg-white border-end p-3 d-flex flex-column" style="width: 240px; min-height: 100vh;">

    <small class="text-uppercase text-muted fw-semibold px-3 mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">
        Menu
    </small>

    <ul class="nav nav-pills flex-column gap-1">

        <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 rounded-2 <?php echo (strpos($current_uri, 'dashboard.php') !== false) ? 'active bg-primary-subtle text-primary fw-semibold' : 'text-secondary'; ?>"
               href="/inventory-management/dashboard.php">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 rounded-2 <?php echo (strpos($current_uri, '/users/index.php') !== false) ? 'active bg-primary-subtle text-primary fw-semibold' : 'text-secondary'; ?>"
               href="/inventory-management/users/index.php">
                <i class="bi bi-people"></i>
                <span>Users</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 rounded-2 <?php echo (strpos($current_uri, '/categories/index.php') !== false) ? 'active bg-primary-subtle text-primary fw-semibold' : 'text-secondary'; ?>"
               href="/inventory-management/categories/index.php">
                <i class="bi bi-tags"></i>
                <span>Categories</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 rounded-2 <?php echo (strpos($current_uri, '/products/index.php') !== false) ? 'active bg-primary-subtle text-primary fw-semibold' : 'text-secondary'; ?>"
               href="/inventory-management/products/index.php">
                <i class="bi bi-box-seam"></i>
                <span>Products</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 rounded-2 <?php echo (strpos($current_uri, '/inventory/index.php') !== false) ? 'active bg-primary-subtle text-primary fw-semibold' : 'text-secondary'; ?>"
               href="/inventory-management/inventory/index.php">
                <i class="bi bi-clipboard-data"></i>
                <span>Inventory</span>
            </a>
        </li>

    </ul>
</div>