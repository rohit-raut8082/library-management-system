<?php

include_once("config/config.php");
include_once(DIR_URL . "auth/auth_check.php");

if (isLoggedIn()) {
    header("Location: " . BASE_URL . "dashboard.php");
} else {
    header("Location: " . BASE_URL . "auth/login.php");
}

exit();
