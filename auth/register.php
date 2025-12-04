<?php
session_start();
include './hermon-baptist-church/db_config.php';

$msg = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email    = trim(strtolower($_POST['email']));
    $pass     = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // Basic validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } elseif ($pass !== $confirm) {
        $error = 'Passwords do not match';
    } elseif (strlen($pass) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        // Check if username or email already exists
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $check->execute([$username, $email]);
        if ($check->fetch()) {
            $error = 'Username or email is already taken';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'member')");
            $stmt->execute([$username, $email, $hash]);
            $msg = 'Account created successfully! You can now <a href="login.php" class="link-accent fw-bold">login here</a>.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Hermon Baptist Church – Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 + Icons -->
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
            color: var(--brand-text);
            box-shadow: 0 0 0 .25rem rgba(65, 90, 119, .5);
        }

        .input-group-text {
            background: transparent;
            border: none;
            color: var(--brand-subtext);
        }

        .btn-accent {
            background: var(--brand-accent);
            color: var(--brand-primary);
            font-weight: 600;
        }

        .btn-accent:hover {
            background: var(--brand-accent-hover);
        }

        .link-accent {
            color: var(--brand-accent);
        }

        .link-accent:hover {
            text-decoration: underline;
        }

        .success-msg {
            color: #34d399;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">

                <!-- Title -->
                <div class="text-center mb-4">
                    <div class="d-flex align-items-center justify-content-center gap-3 mb-3">
                        <i class="bi bi-building-fill fs-1 text-brand-accent"></i>
                        <h1 class="h3 fw-bold">Hermon Baptist Church</h1>
                    </div>
                    <p class="text-brand-subtext">Create your account to get started.</p>
                </div>

                <!-- Register Card -->
                <div class="card p-4 p-md-5">

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <?php if ($msg): ?>
                        <div class="alert alert-success text-center success-msg"><?= $msg ?></div>
                    <?php endif; ?>

                    <?php if (!$msg): ?>
                        <form method="POST">
                            <div class="mb-3">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" name="username" class="form-control" placeholder="Username" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" name="phone" class="form-control" placeholder="Phone Number" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" placeholder="Email address" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-accent w-100">Create Account</button>
                        </form>
                    <?php endif; ?>

                </div>

                <!-- Login link -->
                <p class="text-center mt-4 text-brand-subtext">
                    Already have an account?
                    <a href="login.php" class="link-accent fw-semibold">Sign In</a>
                </p>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>