<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
session_start();
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']); // Clear after display
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Hermon Baptist Church – Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --brand-primary: #0d1b2a;
            --brand-secondary: #1b263b;
            --brand-text: #e0e1dd;
            --brand-subtext: #778da9;
            --brand-accent: #415a77;
            --brand-accent-hover: #5d7799;
        }

        body {
            background: var(--brand-primary);
            color: var(--brand-text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            background: var(--brand-secondary);
            border: none;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .3);
        }

        .form-control {
            background: #2d3748;
            border: none;
            color: var(--brand-text);
            padding-left: 2.8rem;
        }

        .form-control::placeholder {
            color: var(--brand-subtext);
        }

        .form-control:focus {
            background: #2d3748;
            box-shadow: 0 0 0 .25rem rgba(65, 90, 119, .5);
        }

        .input-group-text {
            background: transparent;
            border: none;
            color: var(--brand-subtext);
        }

        .btn-accent {
            background: var(--brand-accent);
            color: #fff;
            font-weight: 600;
        }

        .btn-accent:hover {
            background: var(--brand-accent-hover);
            color: #fff;
        }

        .link-accent {
            color: var(--brand-accent);
        }

        .link-accent:hover {
            color: #fff;
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">

                <div class="text-center mb-4">
                    <div class="d-flex align-items-center justify-content-center gap-3 mb-3">
                        <i class="bi bi-building-fill fs-1" style="color:var(--brand-accent)"></i>
                        <h1 class="h3 fw-bold">Hermon Baptist Church</h1>
                    </div>
                    <p class="text-muted">Welcome back! Please sign in to your account.</p>
                </div>

                <div class="card p-4 p-md-5">

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form method="POST" action="../auth/form_handler.php">
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control" placeholder="Enter your email" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label text-brand-subtext" for="remember">Remember me</label>
                            </div>
                            <a href="forgot-password.php" class="link-accent small">Forgot password?</a>
                        </div>

                        <button type="submit" class="btn btn-accent w-100">Sign In</button>
                    </form>
                </div>

                <p class="text-center mt-4 text-brand-subtext">
                    Don't have an account? <a href="register.php" class="link-accent fw-semibold">Sign Up</a>
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>