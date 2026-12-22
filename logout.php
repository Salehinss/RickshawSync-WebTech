<?php
session_start();

$portal = $_GET["portal"] ?? "";
if ($portal != "customer" && $portal != "employee" && $portal != "admin") {
    exit;
}

unset($_SESSION[$portal]);
if ($portal == "admin") {
    unset($_SESSION["first"]);
}

if (!isset($_SESSION["customer"]) && !isset($_SESSION["employee"]) && !isset($_SESSION["admin"])) {
    session_unset();
    session_destroy();
}

if ($portal == "customer") {
    header("Location: index.html");
} else {
    header("Location: " . $portal . "-login.html");
}
exit;
