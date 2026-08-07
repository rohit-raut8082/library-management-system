<?php
include_once("../config/config.php");
include_once(DIR_URL . "auth/auth_check.php");

requireLogin();
include_once(DIR_URL . "config/database.php");
include_once(DIR_URL . "models/student.php");

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    $_SESSION['error'] = "Invalid student ID.";
    header("Location: " . BASE_URL . "students/manage-student.php");
    exit();
}

$res = deleteStudent($conn, $id);

if ($res) {

    $_SESSION['success'] = "Student Deleted Successfully.";
} else {

    $_SESSION['error'] = "Unable to delete student.";
}

header("Location: " . BASE_URL . "students/manage-student.php");


exit();
