<?php
//checks if a php session hasn't been started yet, and starts one so the server can track who is logged in accross page visits.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
//defines a helper function that enforces login access.
function requireLogin(): void
{
    //checks if user_id is missing or empty in the session (meaning the vector isn't logged in yet)
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php'); //redirects unauthenticated visitors to login.php and immediately stops the rest of the page from running
        exit;
    }
}