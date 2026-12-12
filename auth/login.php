<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (isset($_SESSION['user_id'])) {
    header("Location: ../dashboard.php");
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    try {
        $conn = getDatabase();

        // Find user by email
        $query = "SELECT
                    user_id,
                    user_name,
                    email,
                    password_hash,
                    STATUS,
                    ROLE
                  FROM users
                  WHERE email = ?
                  LIMIT 1";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        if ($user && password_verify($password, $user['password_hash'])) {
            if (strtolower($user['STATUS']) !== 'active') {
                $error = "Your account is inactive.";
            } else {
                // Prevent session fixation
                session_regenerate_id(true);

                // Save user information
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_name'] = $user['user_name'];
                $_SESSION['role'] = $user['ROLE'];

                // Redirect to dashboard
                header("Location: ../dashboard.php");
                exit;
            }
        } else {
            $error = "Invalid email or password.";
        }
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        $error = "Login failed. Please try again.";
    }
}

include __DIR__ . '/../includes/header.php';
?>

<style>
    .login-canvas {
        background-color: #f8fafc;
        background-image:
            radial-gradient(circle at 18% 12%, rgba(37, 99, 235, 0.07) 0%, transparent 42%),
            radial-gradient(circle at 82% 88%, rgba(15, 23, 42, 0.05) 0%, transparent 45%);
    }

    .login-card {
        border: 1px solid #e2e8f0;
        border-radius: 1.25rem;
        background-color: #ffffff;
        box-shadow: 0 18px 38px -12px rgba(15, 23, 42, 0.08), 0 4px 12px -4px rgba(15, 23, 42, 0.03);
        animation: cardEntrance 0.4s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .brand-mark {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        box-shadow: 0 8px 18px -4px rgba(37, 99, 235, 0.38);
    }

    .field-group {
        border: 1px solid #cbd5e1;
        border-radius: 0.7rem;
        background-color: #f8fafc;
        overflow: hidden;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
    }

    .field-group:hover {
        border-color: #94a3b8;
    }

    .field-group:focus-within {
        background-color: #ffffff;
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.14);
    }

    .field-group .input-group-text,
    .field-group .form-control,
    .field-group .btn-eye {
        border: none !important;
        box-shadow: none !important;
        background-color: transparent;
    }

    .field-group .input-group-text {
        color: #64748b;
        padding-left: 0.95rem;
        padding-right: 0.55rem;
        transition: color 0.2s ease;
    }

    .field-group:focus-within .input-group-text {
        color: #2563eb;
    }

    .field-group .form-control {
        padding-top: 0.68rem;
        padding-bottom: 0.68rem;
        font-size: 0.94rem;
        color: #0f172a;
    }

    .field-group .form-control::placeholder {
        color: #94a3b8;
    }

    .btn-eye {
        color: #64748b;
        padding-left: 0.75rem;
        padding-right: 0.95rem;
        transition: color 0.15s ease;
    }

    .btn-eye:hover {
        color: #0f172a;
    }

    .btn-login {
        background-color: #2563eb;
        border-color: #2563eb;
        border-radius: 0.7rem;
        padding-top: 0.72rem;
        padding-bottom: 0.72rem;
        font-size: 0.95rem;
        box-shadow: 0 4px 12px -2px rgba(37, 99, 235, 0.35);
        transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-login:hover {
        background-color: #1d4ed8;
        border-color: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 10px 20px -4px rgba(37, 99, 235, 0.42);
    }

    .btn-login:active {
        transform: translateY(0);
    }

    .btn-cancel-subtle {
        border-radius: 0.7rem;
        padding-top: 0.65rem;
        padding-bottom: 0.65rem;
        border: 1px solid #e2e8f0;
        background-color: #ffffff;
        color: #475569;
        font-size: 0.9rem;
        transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }

    .btn-cancel-subtle:hover {
        background-color: #f1f5f9;
        border-color: #cbd5e1;
        color: #0f172a;
    }

    @keyframes cardEntrance {
        from {
            opacity: 0;
            transform: translateY(14px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="login-canvas min-vh-100 d-flex flex-column justify-content-center py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-9 col-md-6 col-lg-5 col-xl-4">

                <!-- Brand Logo -->
                <div class="text-center mb-4">
                    <a href="/Inventory_Management_stsm/index.php" class="text-decoration-none d-inline-flex flex-column align-items-center gap-2">
                        <span class="brand-mark">
                            <i class="bi bi-boxes"></i>
                        </span>
                        <span class="fw-bold fs-4" style="color: #0f172a; letter-spacing: -0.025em;">StockFlow</span>
                    </a>
                </div>

                <!-- Login Card -->
                <div class="card login-card">
                    <div class="card-body p-4 p-sm-5">

                        <div class="text-center mb-4">
                            <h4 class="fw-bold mb-1" style="color: #0f172a; letter-spacing: -0.02em;">Welcome Back</h4>
                            <p class="text-secondary small mb-0">Sign in to manage your inventory</p>
                        </div>

                        <?php if (isset($_GET['registered']) && empty($error)): ?>
                            <div class="alert alert-success border-0 bg-success-subtle text-success-emphasis rounded-3 d-flex align-items-center gap-2 small py-2.5 px-3 mb-3" role="alert">
                                <i class="bi bi-check-circle-fill flex-shrink-0"></i>
                                <div>Account created! Please sign in.</div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger border-0 bg-danger-subtle text-danger-emphasis rounded-3 d-flex align-items-center gap-2 small py-2.5 px-3 mb-3" role="alert">
                                <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
                                <div><?= htmlspecialchars($error) ?></div>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="" id="loginForm">

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label small fw-semibold" style="color: #334155;">Email Address</label>
                                <div class="input-group field-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email"
                                           class="form-control"
                                           id="email"
                                           name="email"
                                           value="<?= htmlspecialchars($email) ?>"
                                           placeholder="name@example.com"
                                           autocomplete="email"
                                           required>
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="mb-4">
                                <label for="password" class="form-label small fw-semibold" style="color: #334155;">Password</label>
                                <div class="input-group field-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password"
                                           class="form-control"
                                           id="password"
                                           name="password"
                                           placeholder="Enter your password"
                                           autocomplete="current-password"
                                           required>
                                    <button class="btn btn-eye"
                                            type="button"
                                            id="togglePassword"
                                            aria-label="Toggle password visibility">
                                        <i class="bi bi-eye" id="toggleIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="d-grid gap-2 pt-1">
                                <button type="submit" class="btn btn-primary btn-login fw-semibold d-inline-flex align-items-center justify-content-center gap-2" id="submitBtn">
                                    <span>Sign In</span>
                                    <i class="bi bi-arrow-right"></i>
                                </button>
                                <a href="../index.php" class="btn btn-cancel-subtle fw-medium">
                                    Cancel
                                </a>
                            </div>

                        </form>

                    </div>
                </div>

                <!-- Footer Link -->
                <p class="text-center text-secondary small mt-4 mb-0">
                    New to StockFlow?
                    <a href="/Inventory_Management_stsm/auth/register.php" class="text-primary text-decoration-none fw-semibold">
                        Create an account
                    </a>
                </p>

            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');
        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';
        toggleIcon.classList.toggle('bi-eye', !isPassword);
        toggleIcon.classList.toggle('bi-eye-slash', isPassword);
    });

    document.getElementById('loginForm').addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span>Signing In...</span>';
    });
</script>

<?php
include __DIR__ . '/../includes/footer.php';
?>