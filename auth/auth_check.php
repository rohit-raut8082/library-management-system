<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


//Check if user is logged in
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

//Require Login

function requireLogin()
{
    if (!isLoggedIn()) {

        $_SESSION['error'] = "Please login to continue.";

        header("Location: " . BASE_URL . "auth/login.php");

        exit();
    }
}

//Redirect logged-in user
function redirectIfLoggedIn()
{
    if (isLoggedIn()) {

        header("Location: " . BASE_URL . "dashboard.php");

        exit();
    }
}


//Get Logged-in User ID
function getUserId()
{
    return $_SESSION['user_id'] ?? null;
}

//Get Logged-in User Name
function getUserName()
{
    return $_SESSION['user_name'] ?? null;
}

//Get Logged-in User Email
function getUserEmail()
{
    return $_SESSION['user_email'] ?? null;
}