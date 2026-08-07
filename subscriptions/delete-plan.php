<?php
include_once("../config/config.php");
include_once(DIR_URL . "auth/auth_check.php");

requireLogin();
include_once(DIR_URL . "config/database.php");
include_once(DIR_URL . "models/subscription.php");

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    $_SESSION['error'] = "Invalid subscription plan ID.";
    header("Location: " . BASE_URL . "subscriptions/add-plan.php");
    exit();
}
// echo "<pre>";
// print_r($id);
// exit();

$res = deleteSubscriptionPlan($conn, $id);


if ($res) {

    $_SESSION['success'] = "Subscription Plan Deleted Successfully.";
} else {

    $_SESSION['error'] = "Unable to delete Plan.";
}

header("Location: " . BASE_URL . "subscriptions/add-plan.php");


exit();

?>