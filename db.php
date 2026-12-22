<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $origin = $_SERVER["HTTP_ORIGIN"] ?? "";
    $site = "http://" . $_SERVER["HTTP_HOST"];
    if (isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] == "on") {
        $site = "https://" . $_SERVER["HTTP_HOST"];
    }
    if ($origin !== $site) {
        exit("Please submit the form from RickshawSync.");
    }
}

mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli("localhost", "root", "", "rickshawsync_final");

if ($conn->connect_error) {
    die("Check XAMPP MySQL and run setup.php first.");
}

$conn->set_charset("utf8mb4");
$conn->query("SET time_zone = '+06:00'");
