<?php
include_once("../config/config.php");
include_once(DIR_URL . "auth/auth_check.php");

requireLogin();
include_once(DIR_URL . "config/database.php");
include_once(DIR_URL . "models/book.php");

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    $_SESSION['error'] = "Invalid book ID.";
    header("Location: " . BASE_URL . "books/manage-book.php");
    exit();
}

$res = deleteBook($conn, $id);

if ($res) {

    $_SESSION['success'] = "Book Deleted Successfully.";
} else {

    $_SESSION['error'] = "Unable to delete book.";
}

header("Location: " . BASE_URL . "books/manage-book.php");


exit();
