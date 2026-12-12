<?php
require_once __DIR__ . '/../config/database.php';

$error = '';
$user_name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_name = trim($_POST['user_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($user_name) || empty($email) || empty($password)) {
        $error = 'All fields are required.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $conn = getDatabase();
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (user_name, email, password_hash) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);

        if (!$stmt) {
            $error = 'Database error: ' . mysqli_error($conn);
        } else {
            mysqli_stmt_bind_param($stmt, 'sss', $user_name, $email, $password_hash);

            try {
                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_close($stmt);
                    mysqli_close($conn);

                    header('Location: /Inventory_Management_stsm/auth/login.php?registered=1');
                    exit();
                } else {
                    $error = 'Registration failed: ' . mysqli_stmt_error($stmt);
                }
            } catch (mysqli_sql_exception $e) {
                // Handle duplicate email/username cleanly if UNIQUE constraint exists
                if ($e->getCode() === 1062) {
                    $error = 'An account with that email or username already exists.';
                } else {
                    $error = 'Registration failed. Please try again.';
                }
            }

            mysqli_stmt_close($stmt);
        }

        mysqli_close($conn);
    }
}

include __DIR__ . '/../includes/header.php';
?>

<style>
    .auth-wrapper {
        background-color: #f1f5f9;
        background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
        background-size: 24px 24px;
    }

    .auth-shell {
        max-width: 920px;
        width: 100%;
        border: 1px solid #e2e8f0;
        border-radius: 1.35rem;
        background-color: #ffffff;
        box-shadow: 0 20px 45px -12px rgba(15, 23, 42, 0.1), 0 4px 12px -4px rgba(15, 23, 42, 0.04);
        overflow: hidden;
        animation: authFadeUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    /* Left Brand Showcase Panel */
    .auth-showcase {
        background: linear-gradient(155deg, #0f172a 0%, #1e293b 55%, #1d4ed8 140%);
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }

    .auth-showcase::before {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(59, 130, 246, 0.28) 0%, transparent 70%);
        top: -80px;
        right: -80px;
        pointer-events: none;
    }

    .showcase-logo-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        background: rgba(59, 130, 246, 0.2);
        border: 1px solid rgba(96, 165, 250, 0.35);
        color: #60a5fa;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .feature-pill {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 0.75rem;
        padding: 0.75rem 0.95rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .feature-pill-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: rgba(59, 130, 246, 0.22);
        color: #93c5fd;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 0.95rem;
    }

    /* Right Form Panel */
    .back-link {
        color: #64748b;
        font-size: 0.84rem;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        transition: color 0.15s ease, transform 0.15s ease;
    }

    .back-link:hover {
        color: #0f172a;
        transform: translateX(-2px);
    }

    .auth-input-group {
        border: 1px solid #cbd5e1;
        border-radius: 0.7rem;
        background-color: #f8fafc;
        overflow: hidden;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
    }

    .auth-input-group:hover {
        border-color: #94a3b8;
    }

    .auth-input-group:focus-within {
        background-color: #ffffff;
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.13);
    }

    .auth-input-group .input-group-text,
    .auth-input-group .form-control,
    .auth-input-group .btn-toggle-pw {
        border: none !important;
        box-shadow: none !important;
        background-color: transparent;
    }

    .auth-input-group .input-group-text {
        color: #64748b;
        padding-left: 0.95rem;
        padding-right: 0.55rem;
        transition: color 0.2s ease;
    }

    .auth-input-group:focus-within .input-group-text {
        color: #2563eb;
    }

    .auth-input-group .form-control {
        padding-top: 0.66rem;
        padding-bottom: 0.66rem;
        font-size: 0.94rem;
        color: #0f172a;
    }

    .auth-input-group .form-control::placeholder {
        color: #94a3b8;
    }

    .btn-toggle-pw {
        color: #64748b;
        padding-left: 0.75rem;
        padding-right: 0.95rem;
        transition: color 0.15s ease;
    }

    .btn-toggle-pw:hover {
        color: #0f172a;
    }

    /* Password Strength Meter */
    .strength-track {
        height: 4px;
        background-color: #e2e8f0;
        border-radius: 999px;
        overflow: hidden;
    }

    .strength-bar {
        height: 100%;
        width: 0%;
        border-radius: 999px;
        transition: width 0.25s ease, background-color 0.25s ease;
    }

    .btn-register {
        background-color: #2563eb;
        border-color: #2563eb;
        border-radius: 0.7rem;
        padding-top: 0.72rem;
        padding-bottom: 0.72rem;
        font-size: 0.95rem;
        box-shadow: 0 4px 12px -2px rgba(37, 99, 235, 0.35);
        transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-register:hover {
        background-color: #1d4ed8;
        border-color: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 10px 20px -4px rgba(37, 99, 235, 0.42);
    }

    .btn-register:active {
        transform: translateY(0);
    }

    @keyframes authFadeUp {
        from {
            opacity: 0;
            transform: translateY(16px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="auth-wrapper min-vh-100 d-flex align-items-center justify-content-center p-3 p-sm-4">
    <div class="auth-shell">
        <div class="row g-0">

            <!-- Left Column: Brand & System Overview (Hidden on small screens) -->
            <div class="col-lg-5 auth-showcase d-none d-lg-flex flex-column justify-content-between p-5">
                <div>
                    <a href="/Inventory_Management_stsm/index.php" class="text-decoration-none d-inline-flex align-items-center gap-2.5 text-white fw-bold fs-4">
                        <span class="showcase-logo-icon me-2">
                            <i class="bi bi-boxes"></i>
                        </span>
                        <span style="letter-spacing: -0.02em;">StockFlow</span>
                    </a>

                    <h3 class="fw-bold mt-4 mb-2 lh-sm" style="letter-spacing: -0.02em;">
                        Set up your workspace in seconds.
                    </h3>
                    <p class="small mb-0" style="color: #94a3b8; line-height: 1.6;">
                        Create an account to organize products, monitor low-stock alerts, and streamline your daily operations.
                    </p>
                </div>

                <div class="d-flex flex-column my-4">
                    <div class="feature-pill mb-2">
                        <span class="feature-pill-icon">
                            <i class="bi bi-lightning-charge"></i>
                        </span>
                        <div>
                            <div class="small fw-semibold text-white">Fast Onboarding</div>
                            <div style="font-size: 0.75rem; color: #94a3b8;">Get started with zero configuration</div>
                        </div>
                    </div>

                    <div class="feature-pill">
                        <span class="feature-pill-icon">
                            <i class="bi bi-box-seam"></i>
                        </span>
                        <div>
                            <div class="small fw-semibold text-white">Centralized Catalog</div>
                            <div style="font-size: 0.75rem; color: #94a3b8;">Manage categories and items effortlessly</div>
                        </div>
                    </div>
                </div>

                <div style="font-size: 0.75rem; color: #64748b;">
                    &copy; <?= date('Y') ?> StockFlow Inventory System
                </div>
            </div>

            <!-- Right Column: Registration Form -->
            <div class="col-12 col-lg-7 p-4 p-sm-5 bg-white">
                <div class="mx-auto" style="max-width: 400px;">

                    <!-- Top Bar: Mobile Logo & Back Link -->
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <a href="../index.php" class="back-link">
                            <i class="bi bi-arrow-left"></i>
                            <span>Back to Home</span>
                        </a>

                        <a href="/Inventory_Management_stsm/index.php" class="d-lg-none text-decoration-none d-inline-flex align-items-center gap-2 fw-bold text-dark">
                            <i class="bi bi-boxes text-primary fs-5"></i>
                            <span>StockFlow</span>
                        </a>
                    </div>

                    <div class="mb-4">
                        <h3 class="fw-bold mb-1" style="color: #0f172a; letter-spacing: -0.025em;">Create an account</h3>
                        <p class="text-secondary small mb-0">Start managing your inventory today.</p>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger border-0 bg-danger-subtle text-danger-emphasis rounded-3 d-flex align-items-center gap-2 small py-2.5 px-3 mb-3" role="alert">
                            <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
                            <div><?= htmlspecialchars($error) ?></div>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="" id="registerForm">

                        <!-- Username -->
                        <div class="mb-3">
                            <label for="user_name" class="form-label small fw-semibold" style="color: #334155;">Username</label>
                            <div class="input-group auth-input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-person"></i>
                                </span>
                                <input type="text"
                                       class="form-control"
                                       id="user_name"
                                       name="user_name"
                                       value="<?= htmlspecialchars($user_name) ?>"
                                       placeholder="Enter your username"
                                       autocomplete="username"
                                       required>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label small fw-semibold" style="color: #334155;">Email Address</label>
                            <div class="input-group auth-input-group">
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
                            <div class="input-group auth-input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input type="password"
                                       class="form-control"
                                       id="password"
                                       name="password"
                                       placeholder="Create a password"
                                       minlength="6"
                                       autocomplete="new-password"
                                       required>
                                <button class="btn btn-toggle-pw"
                                        type="button"
                                        id="togglePassword"
                                        aria-label="Toggle password visibility">
                                    <i class="bi bi-eye" id="toggleIcon"></i>
                                </button>
                            </div>

                            <!-- Password Strength & Requirement Feedback -->
                            <div class="mt-2">
                                <div class="strength-track mb-1">
                                    <div class="strength-bar" id="strengthBar"></div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center" style="font-size: 0.76rem;">
                                    <span class="text-secondary" id="passwordHint">Must be at least 6 characters.</span>
                                    <span class="fw-semibold" id="strengthLabel"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid pt-1">
                            <button type="submit" class="btn btn-primary btn-register fw-semibold d-inline-flex align-items-center justify-content-center gap-2" id="submitBtn">
                                <span>Create Account</span>
                                <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>

                    </form>

                    <!-- Sign In Link -->
                    <div class="border-top mt-4 pt-3 text-center">
                        <p class="text-secondary small mb-0">
                            Already have an account?
                            <a href="/Inventory_Management_stsm/auth/login.php" class="text-primary text-decoration-none fw-semibold">
                                Sign in
                            </a>
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
    const strengthBar = document.getElementById('strengthBar');
    const strengthLabel = document.getElementById('strengthLabel');
    const passwordHint = document.getElementById('passwordHint');

    // Toggle Password Visibility
    document.getElementById('togglePassword').addEventListener('click', function () {
        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';
        toggleIcon.classList.toggle('bi-eye', !isPassword);
        toggleIcon.classList.toggle('bi-eye-slash', isPassword);
    });

    // Live Password Strength Indicator
    passwordInput.addEventListener('input', function () {
        const val = passwordInput.value;

        if (!val) {
            strengthBar.style.width = '0%';
            strengthLabel.textContent = '';
            passwordHint.textContent = 'Must be at least 6 characters.';
            passwordHint.className = 'text-secondary';
            return;
        }

        let score = 0;
        if (val.length >= 6) score++;
        if (val.length >= 10) score++;
        if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
        if (/\d/.test(val) || /[^A-Za-z0-9]/.test(val)) score++;

        if (val.length < 6) {
            strengthBar.style.width = '25%';
            strengthBar.style.backgroundColor = '#ef4444';
            strengthLabel.textContent = 'Too short';
            strengthLabel.style.color = '#ef4444';
            passwordHint.textContent = `${6 - val.length} more character(s) needed`;
            passwordHint.className = 'text-danger';
        } else if (score <= 2) {
            strengthBar.style.width = '55%';
            strengthBar.style.backgroundColor = '#f59e0b';
            strengthLabel.textContent = 'Fair';
            strengthLabel.style.color = '#d97706';
            passwordHint.textContent = 'Minimum length met';
            passwordHint.className = 'text-success';
        } else if (score === 3) {
            strengthBar.style.width = '80%';
            strengthBar.style.backgroundColor = '#2563eb';
            strengthLabel.textContent = 'Good';
            strengthLabel.style.color = '#2563eb';
            passwordHint.textContent = 'Strong combination';
            passwordHint.className = 'text-success';
        } else {
            strengthBar.style.width = '100%';
            strengthBar.style.backgroundColor = '#16a34a';
            strengthLabel.textContent = 'Strong';
            strengthLabel.style.color = '#16a34a';
            passwordHint.textContent = 'Great password strength';
            passwordHint.className = 'text-success';
        }
    });

    // Submit Button Loading Feedback
    document.getElementById('registerForm').addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span>Creating Account...</span>';
    });
</script>

<?php
include __DIR__ . '/../includes/footer.php';
?>