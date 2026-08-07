<?php

include_once("../config/config.php");
include_once(DIR_URL . "auth/auth_check.php");
requireLogin();
include_once(DIR_URL . "config/database.php");

$userId = getUserId();
$errors = [];

$stmt = $conn->prepare("SELECT id, name, email, status, created_at FROM users WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    $_SESSION['error'] = "Unable to load your profile.";
    header("Location: " . BASE_URL . "dashboard.php");
    exit();
}

if (isset($_POST['update_profile'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name === '') {
        $errors[] = "Name is required.";
    } elseif (mb_strlen($name) < 2) {
        $errors[] = "Name must contain at least 2 characters.";
    }

    if ($email === '') {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (empty($errors)) {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1");
        $check->bind_param("si", $email, $userId);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            $errors[] = "This email address is already in use.";
        } else {
            $update = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            $update->bind_param("ssi", $name, $email, $userId);

            if ($update->execute()) {
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                $_SESSION['success'] = "Profile updated successfully.";
                header("Location: " . BASE_URL . "auth/profile.php");
                exit();
            }

            $errors[] = "Unable to update profile. Please try again.";
        }
    }

    $_SESSION['errors'] = $errors;
}

if (isset($_POST['change_password'])) {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($currentPassword === '') {
        $errors[] = "Current password is required.";
    }

    if (strlen($newPassword) < 8) {
        $errors[] = "New password must be at least 8 characters.";
    }

    if ($newPassword !== $confirmPassword) {
        $errors[] = "New password and confirm password do not match.";
    }

    if (empty($errors)) {
        $passwordStmt = $conn->prepare("SELECT password FROM users WHERE id = ? LIMIT 1");
        $passwordStmt->bind_param("i", $userId);
        $passwordStmt->execute();
        $currentUser = $passwordStmt->get_result()->fetch_assoc();

        if (!$currentUser || !password_verify($currentPassword, $currentUser['password'])) {
            $errors[] = "Current password is incorrect.";
        } else {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $updatePassword = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $updatePassword->bind_param("si", $hashedPassword, $userId);

            if ($updatePassword->execute()) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $userId;
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['success'] = "Password changed successfully.";
                header("Location: " . BASE_URL . "auth/profile.php");
                exit();
            }

            $errors[] = "Unable to change password. Please try again.";
        }
    }

    $_SESSION['errors'] = $errors;
}

include_once(DIR_URL . "include/header.php");
include_once(DIR_URL . "include/topbar.php");
include_once(DIR_URL . "include/sidebar.php");
?>

<main class="mt-5 pt-3">
    <div class="container-fluid py-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
            <div>
                <h3 class="fw-bold mb-1">My Profile</h3>
                <p class="text-muted mb-0">Manage your administrator account and security settings.</p>
            </div>
        </div>

        <?php include_once(DIR_URL . "include/alerts.php"); ?>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4 text-center">
                        <img src="<?php echo BASE_URL; ?>assets/image/User.png" class="profile-avatar mb-3" alt="Administrator profile">
                        <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($user['name']); ?></h4>
                        <p class="text-muted mb-3"><?php echo htmlspecialchars($user['email']); ?></p>
                        <span class="badge text-bg-success px-3 py-2">Administrator</span>

                        <hr class="my-4">

                        <div class="text-start small">
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Account status</span>
                                <span class="fw-semibold text-success">Active</span>
                            </div>
                            <div class="d-flex justify-content-between py-2">
                                <span class="text-muted">Member since</span>
                                <span class="fw-semibold"><?php echo date('d M Y', strtotime($user['created_at'])); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Profile Information</h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-medium">Name</label>
                                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium">Email</label>
                                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                </div>
                            </div>
                            <button type="submit" name="update_profile" class="btn btn-primary mt-4">
                                <i class="fa-solid fa-floppy-disk me-1"></i> Save Changes
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card border-0 shadow-sm" id="change-password">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Change Password</h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-medium">Current Password</label>
                                <input type="password" name="current_password" class="form-control" autocomplete="current-password" required>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-medium">New Password</label>
                                    <input type="password" name="new_password" class="form-control" minlength="8" autocomplete="new-password" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium">Confirm Password</label>
                                    <input type="password" name="confirm_password" class="form-control" minlength="8" autocomplete="new-password" required>
                                </div>
                            </div>
                            <div class="form-text mt-2">Use at least 8 characters. A longer password is recommended.</div>
                            <button type="submit" name="change_password" class="btn btn-dark mt-4">
                                <i class="fa-solid fa-key me-1"></i> Change Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include_once(DIR_URL . "include/footer.php"); ?>
