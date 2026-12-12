<?php
    include __DIR__ . '/includes/header.php';
?>

<div class="bg-white text-dark min-vh-100 d-flex flex-column">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top py-3">
        <div class="container">

            <a href="/Inventory_Management_stsm/index.php"
               class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark">
                <i class="bi bi-boxes text-primary fs-4"></i>
                <span>StockFlow</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto gap-lg-4">
                    <li class="nav-item">
                        <a class="nav-link text-secondary" href="#preview">Preview</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-secondary" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-secondary" href="#how-it-works">How It Works</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                    <a href="/Inventory_Management_stsm/auth/login.php"
                       class="btn btn-link text-dark text-decoration-none">
                        Sign In
                    </a>
                    <a href="/Inventory_Management_stsm/auth/register.php"
                       class="btn btn-primary px-4">
                        Get Started
                    </a>
                </div>
            </div>

        </div>
    </nav>


    <!-- HERO SECTION -->
    <section class="py-5">
        <div class="container py-4 py-lg-5">

            <div class="row justify-content-center text-center">
                <div class="col-lg-8">

                    <p class="text-primary fw-semibold small text-uppercase mb-3">
                        Inventory Management System
                    </p>

                    <h1 class="display-4 fw-bold text-dark mb-4">
                        Inventory management, made simple.
                    </h1>

                    <p class="lead text-secondary mb-5">
                        Manage products, organize categories, and track stock levels in real time from one clean, straightforward workspace.
                    </p>

                    <div class="d-flex justify-content-center flex-wrap gap-3">
                        <a href="/Inventory_Management_stsm/auth/register.php"
                           class="btn btn-primary btn-lg px-4">
                            Start Managing Inventory
                        </a>
                        <a href="/Inventory_Management_stsm/auth/login.php"
                           class="btn btn-outline-secondary btn-lg px-4">
                            Sign In
                        </a>
                    </div>

                </div>
            </div>


            <!-- DASHBOARD PREVIEW -->
            <div id="preview" class="row justify-content-center mt-5 pt-3">
                <div class="col-xl-10">

                    <div class="border rounded-4 overflow-hidden bg-light">

                        <!-- Header Bar -->
                        <div class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
                            <span class="fw-semibold small text-dark">
                                <i class="bi bi-grid-1x2 text-primary me-2"></i>Dashboard Overview
                            </span>
                            <span class="text-secondary small">Sample Data</span>
                        </div>

                        <!-- Content -->
                        <div class="p-3 p-md-4">

                            <!-- KPI Row -->
                            <div class="row g-3 mb-4">
                                <div class="col-6 col-lg-3">
                                    <div class="bg-white border rounded-3 p-3">
                                        <small class="text-secondary d-block mb-1">Total Products</small>
                                        <h4 class="fw-bold mb-0">1,248</h4>
                                    </div>
                                </div>
                                <div class="col-6 col-lg-3">
                                    <div class="bg-white border rounded-3 p-3">
                                        <small class="text-secondary d-block mb-1">Categories</small>
                                        <h4 class="fw-bold mb-0">24</h4>
                                    </div>
                                </div>
                                <div class="col-6 col-lg-3">
                                    <div class="bg-white border rounded-3 p-3">
                                        <small class="text-secondary d-block mb-1">Low Stock Alerts</small>
                                        <h4 class="fw-bold text-warning-emphasis mb-0">18</h4>
                                    </div>
                                </div>
                                <div class="col-6 col-lg-3">
                                    <div class="bg-white border rounded-3 p-3">
                                        <small class="text-secondary d-block mb-1">Team Members</small>
                                        <h4 class="fw-bold mb-0">8</h4>
                                    </div>
                                </div>
                            </div>

                            <!-- Table & Stock Health -->
                            <div class="row g-3">
                                <div class="col-lg-8">
                                    <div class="bg-white border rounded-3 p-3 p-md-4 h-100">
                                        <h6 class="fw-bold mb-3">Recent Products</h6>
                                        <div class="table-responsive">
                                            <table class="table align-middle mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th class="small text-secondary fw-normal">Product</th>
                                                        <th class="small text-secondary fw-normal">Quantity</th>
                                                        <th class="small text-secondary fw-normal text-end">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="fw-medium">Wireless Mouse</td>
                                                        <td>145</td>
                                                        <td class="text-end">
                                                            <span class="badge bg-success-subtle text-success fw-normal">In Stock</span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-medium">Mechanical Keyboard</td>
                                                        <td>8</td>
                                                        <td class="text-end">
                                                            <span class="badge bg-warning-subtle text-warning-emphasis fw-normal">Low Stock</span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-medium border-0">LED Monitor</td>
                                                        <td class="border-0">62</td>
                                                        <td class="text-end border-0">
                                                            <span class="badge bg-success-subtle text-success fw-normal">In Stock</span>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="bg-white border rounded-3 p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                                        <div>
                                            <h6 class="fw-bold mb-1">Stock Health</h6>
                                            <p class="text-secondary small mb-4">Inventory availability</p>

                                            <div class="progress mb-4" style="height: 8px;">
                                                <div class="progress-bar bg-success" style="width: 80%"></div>
                                                <div class="progress-bar bg-warning" style="width: 15%"></div>
                                                <div class="progress-bar bg-danger" style="width: 5%"></div>
                                            </div>
                                        </div>

                                        <div class="vstack gap-2 small">
                                            <div class="d-flex justify-content-between">
                                                <span class="text-secondary">Healthy Stock</span>
                                                <span class="fw-semibold">80%</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span class="text-secondary">Low Stock</span>
                                                <span class="fw-semibold">15%</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span class="text-secondary">Out of Stock</span>
                                                <span class="fw-semibold">5%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>


    <!-- FEATURES -->
    <section id="features" class="py-5 border-top">
        <div class="container py-4">

            <div class="text-center mb-5">
                <h2 class="fw-bold mb-2">Everything you need, nothing you don't.</h2>
                <p class="text-secondary">Core tools built for clear, everyday inventory tracking.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="border rounded-3 p-4 h-100">
                        <i class="bi bi-box-seam text-primary fs-4 d-block mb-3"></i>
                        <h6 class="fw-bold mb-2">Product Management</h6>
                        <p class="text-secondary small mb-0">
                            Organize items with details, pricing, images, and SKU numbers.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="border rounded-3 p-4 h-100">
                        <i class="bi bi-folder2-open text-primary fs-4 d-block mb-3"></i>
                        <h6 class="fw-bold mb-2">Smart Categories</h6>
                        <p class="text-secondary small mb-0">
                            Group and filter your catalog cleanly by product category.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="border rounded-3 p-4 h-100">
                        <i class="bi bi-bar-chart-line text-primary fs-4 d-block mb-3"></i>
                        <h6 class="fw-bold mb-2">Stock Monitoring</h6>
                        <p class="text-secondary small mb-0">
                            Track quantities and spot low-stock items before they run out.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="border rounded-3 p-4 h-100">
                        <i class="bi bi-people text-primary fs-4 d-block mb-3"></i>
                        <h6 class="fw-bold mb-2">User Management</h6>
                        <p class="text-secondary small mb-0">
                            Manage team accounts and control system access permissions.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </section>


    <!-- HOW IT WORKS -->
    <section id="how-it-works" class="bg-light py-5 border-top border-bottom">
        <div class="container py-4">

            <div class="text-center mb-5">
                <h2 class="fw-bold mb-2">Get started in 3 steps</h2>
                <p class="text-secondary">A straightforward workflow from setup to daily tracking.</p>
            </div>

            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="p-3">
                        <span class="text-primary fw-bold d-block mb-2">01</span>
                        <h6 class="fw-bold mb-2">Create Your Account</h6>
                        <p class="text-secondary small mb-0">
                            Register and sign in to access your inventory workspace.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-3">
                        <span class="text-primary fw-bold d-block mb-2">02</span>
                        <h6 class="fw-bold mb-2">Add Your Products</h6>
                        <p class="text-secondary small mb-0">
                            Set up categories and add items with their starting stock counts.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-3">
                        <span class="text-primary fw-bold d-block mb-2">03</span>
                        <h6 class="fw-bold mb-2">Track Your Inventory</h6>
                        <p class="text-secondary small mb-0">
                            Monitor stock levels and update quantities as items move.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </section>


    <!-- FINAL CTA -->
    <section class="py-5">
        <div class="container py-4 text-center">
            <h2 class="fw-bold mb-3">Ready to organize your inventory?</h2>
            <p class="text-secondary mb-4">Create an account and start tracking your stock in minutes.</p>
            <a href="/Inventory_Management_stsm/auth/register.php" class="btn btn-primary btn-lg px-4">
                Create Your Account
            </a>
        </div>
    </section>


    <!-- FOOTER -->
    <footer class="border-top py-4 mt-auto">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <span class="fw-bold text-dark">
                <i class="bi bi-boxes text-primary me-1"></i> StockFlow
            </span>

            <small class="text-secondary">
                &copy; <?= date('Y') ?> StockFlow. Inventory Management System.
            </small>

            <div class="d-flex gap-3">
                <a href="/Inventory_Management_stsm/auth/login.php" class="text-secondary text-decoration-none small">Sign In</a>
                <a href="/Inventory_Management_stsm/auth/register.php" class="text-secondary text-decoration-none small">Register</a>
            </div>
        </div>
    </footer>

</div>

<?php
    include __DIR__ . '../includes/footer.php';
?>