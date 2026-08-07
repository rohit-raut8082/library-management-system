<?php

include_once("../config/config.php");
include_once(DIR_URL . "auth/auth_check.php");

requireLogin();
include_once(DIR_URL . "config/database.php");
include_once(DIR_URL . "models/loan.php");

$loan_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$loan_id || $loan_id <= 0) {
    $_SESSION['error'] = "Invalid loan ID.";
    header("Location: " . BASE_URL . "loans/manage-loan.php");
    exit();
}

$loan = getLoanById($conn, $loan_id);

if (!$loan) {
    $_SESSION['error'] = "Loan record not found.";
    header("Location: " . BASE_URL . "loans/manage-loan.php");
    exit();
}

$conn->begin_transaction();

try {

    $loanUpdated = updateLoanStatus($conn, $loan_id);
    $quantityUpdated = increaseBookQuantity($conn, $loan['book_id']);

    if (!$loanUpdated || !$quantityUpdated) {
        throw new Exception("Unable to update loan or book quantity.");
    }

    $conn->commit();

    $_SESSION['success'] = "Book Returned Successfully.";

}
catch(Exception $e){

    $conn->rollback();

    $_SESSION['error']="Something went wrong.";

}

header("LOCATION:" . BASE_URL . "loans/manage-loan.php");
?>