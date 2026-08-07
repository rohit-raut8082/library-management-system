<?php
include_once("../config/config.php");
include_once(DIR_URL . "auth/auth_check.php");

requireLogin();
include_once(DIR_URL . "config/database.php");
include_once(DIR_URL . "models/student.php");

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$status = filter_input(INPUT_GET, 'status', FILTER_VALIDATE_INT);

if (!$id || $id <= 0 || !in_array($status, [0, 1], true)) {
    $_SESSION['error'] = "Invalid student status request.";
    header("Location: " . BASE_URL . "students/manage-student.php");
    exit();
}

changeStudentStatus($conn, $id, $status);

header("Location: " . BASE_URL . "students/manage-student.php");

exit();
