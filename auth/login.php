<?php
session_start();
include './hermon-baptist-church/db_config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    if ($email && $pass) {
        $stmt = $pdo->prepare("SELECT id, username, email, password, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row && password_verify($pass, $row['password'])) {
            $_SESSION['user_id']   = $row['id'];
            $_SESSION['username']  = $row['username'];
            $_SESSION['email']     = $row['email'];
            $_SESSION['role']      = $row['role'];
            header('Location: index.php');
            exit;
        } else {
            $error = 'Invalid email or password';
        }
    } else {
        $error = 'Please fill both fields';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Hermon Baptist Church – Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --brand-primary: #0d1b2a;
            /* dark navy */
            --brand-secondary: #1b263b;
            /* slightly lighter */
            --brand-text: #e0e1dd;
            /* light gray */
            --brand-subtext: #778da9;
            /* muted blue-gray */
            --brand-accent: #415a77;
            /* accent */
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
            transition: background .3s;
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
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">

                <!-- Logo + Title -->
                <div class="text-center mb-4">
                    <div class="d-flex align-items-center justify-content-center gap-3 mb-3">
                        <i class="bi bi-building-fill fs-1 text-brand-accent"></i>
                        <h1 class="h3 fw-bold">Hermon Baptist Church</h1>
                    </div>
                    <p class="text-brand-subtext">Welcome back! Please sign in to your account.</p>
                </div>
                <!-- Login Card -->
                <div class="card p-4 p-md-5">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="">
                            <label for="email" class="visually-hidden">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" id="email" name="email" class="form-control"
                                    placeholder="Enter your email"
                                    value="<?= isset($_COOKIE["email"]) ? $_COOKIE["email"] : "" ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="visually-hidden">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" id="password" name="password" class="form-control"
                                    placeholder="***********"
                                    value="<?= isset($_COOKIE["password"]) ? $_COOKIE["password"] : "" ?>?>" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mb-3">
                            <a href="#" class="link-accent small">Forgot password?</a>
                        </div>

                        <button type="submit" class="btn btn-accent w-100">Sign In</button>
                    </form>
                </div>

                <!-- Register link -->
                <p class="text-center mt-4 text-brand-subtext">
                    Don't have an account?
                    <a href="register.php" class="link-accent fw-semibold">Sign Up</a>
                </p>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS (optional – only for future interactive components) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>