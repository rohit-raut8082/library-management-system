<?php

include_once("../config/config.php");

// Remove all session data and end the current session.
$_SESSION = [];
session_destroy();

header("Location: " . BASE_URL . "auth/login.php");
exit();
