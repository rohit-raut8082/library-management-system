<?php
include_once("../config/config.php");
include_once(DIR_URL . "auth/auth_check.php");

requireLogin();
include_once(DIR_URL . "config/database.php");
include_once(DIR_URL . "models/loan.php");

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    $_SESSION['error'] = "Invalid loan ID.";
    header("Location: " . BASE_URL . "loans/manage-loan.php");
    exit();
}

$res = deleteLoan($conn, $id);

if ($res) {

    $_SESSION['success'] = "Record Deleted Successfully.";
} else {

    $_SESSION['error'] = "Unable to delete Loan Record.";
}

header("Location: " . BASE_URL . "loans/manage-loan.php");


exit();
