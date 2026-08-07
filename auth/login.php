<?php

include_once("../config/config.php");
include_once(DIR_URL . "auth/auth_check.php");
include_once(DIR_URL . "config/database.php");

redirectIfLoggedIn();

$errors = [];
$email = '';

if (isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '') {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if ($password === '') {
        $errors[] = "Password is required.";
    }

    if (empty($errors)) {
        $sql = "SELECT id, name, email, password, status
                FROM users
                WHERE email = ?
                LIMIT 1";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if ((int)$user['status'] !== 1) {
                $errors[] = "Your account is inactive.";
            } elseif (password_verify($password, $user['password'])) {
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];

                header("Location: " . BASE_URL . "dashboard.php");
                exit();
            } else {
                $errors[] = "Invalid email or password.";
            }
        } else {
            $errors[] = "Invalid email or password.";
        }
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="<?php echo BASE_URL; ?>assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <script src="<?php echo BASE_URL; ?>assets/js/c0a05e51b0.js" crossorigin="anonymous"></script>
    <title>Login | LMS</title>
</head>
<body class="auth-page">
    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
        <div class="row justify-content-center w-100">
            <div class="col-12 col-sm-10 col-md-9 col-lg-8 col-xl-7">
                <div class="card border-0 shadow-lg overflow-hidden auth-card">
                    <div class="row g-0">
                        <div class="col-md-5 d-none d-md-block">
                            <img src="<?php echo BASE_URL; ?>assets/image/Lib3.jpg" class="auth-image h-100 w-100" alt="Library">
                        </div>
                        <div class="col-12 col-md-7">
                            <div class="card-body p-4 p-lg-5">
                                <div class="mb-4">
                                    <span class="text-primary fw-semibold small">LIBRARY MANAGEMENT SYSTEM</span>
                                    <h1 class="h2 fw-bold mt-2 mb-2">Welcome Back</h1>
                                    <p class="text-muted mb-0">Sign in to continue to your admin dashboard.</p>
                                </div>

                                <?php include_once(DIR_URL . "include/alerts.php"); ?>

                                <form method="POST" novalidate>
                                    <div class="mb-3">
                                        <label for="email" class="form-label fw-medium">Email Address</label>
                                        <input type="email" id="email" name="email" class="form-control" placeholder="admin@example.com" value="<?php echo htmlspecialchars($email); ?>" autocomplete="email" required>
                                    </div>

                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <label for="password" class="form-label fw-medium">Password</label>
                                        </div>
                                        <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" autocomplete="current-password" required>
                                    </div>

                                    <button type="submit" name="login" class="btn btn-primary w-100 py-2 fw-semibold">
                                        <i class="fa-solid fa-right-to-bracket me-1"></i> Sign In
                                    </button>
                                </form>

                                <p class="text-muted small text-center mt-4 mb-0">Administrator access only</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="<?php echo BASE_URL; ?>assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
