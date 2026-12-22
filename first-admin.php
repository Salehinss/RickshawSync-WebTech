<?php
session_start();
require "db.php";

if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_SESSION["first"])) {
    exit("Log in to confirm your first admin account.");
}

$id = $_SESSION["first"];
unset($_SESSION["first"]);
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

$stmt = $conn->prepare("SELECT password_hash FROM accounts WHERE id=? AND email=? AND portal='admin'");
$stmt->bind_param("is", $id, $email);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row || !password_verify($password, $row["password_hash"])) {
    exit("Please log in again.");
}

$stmt = $conn->prepare("UPDATE accounts SET approved=1
                       WHERE id=? AND portal='admin' AND approved=0
                       AND NOT EXISTS (SELECT id FROM accounts WHERE portal='admin' AND approved=1)");
$stmt->bind_param("i", $id);
if (!$stmt->execute()) {
    exit("Please log in again to check approval.");
}
$result = $conn->query("SELECT id FROM accounts WHERE portal='admin' AND approved=1");
$admin = $result->fetch_assoc();
if ($admin && $admin["id"] == $id) {
    header("Location: admin-login.html?confirmed=1");
    exit;
}
echo "Your account is waiting for admin confirmation.";
