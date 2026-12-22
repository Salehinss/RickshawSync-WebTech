<?php
session_start();
require "db.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.html");
    exit;
}

$portal = $_POST["portal"] ?? "";
$action = $_POST["action"] ?? "";

if ($portal != "customer" && $portal != "employee" && $portal != "admin") {
    exit("Choose a valid portal.");
}

if ($action == "signup") {
    if (!isset($_POST["terms"])) {
        exit("Please agree to the Terms and Conditions.");
    }

    $accountType = $portal;
    $id = 0;
    require "functions.php";
    if ($error != "") {
        exit($error);
    }

    $approved = 0;
    $login = $portal . "-login.html";
    if ($portal == "customer") {
        $approved = 1;
        $login = "index.html";
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO accounts (portal, full_name, email, phone, job_role, password_hash, approved)
                           VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssi", $portal, $name, $email, $phone, $role, $hash, $approved);
    if (!$stmt->execute()) {
        exit("Could not register. Check your details and try again.");
    }
    header("Location: " . $login . "?registered=1");
    exit;
}

if ($action != "login") {
    exit("Please use the login form.");
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

$stmt = $conn->prepare("SELECT id, password_hash, approved FROM accounts WHERE email=? AND portal=?");
$stmt->bind_param("ss", $email, $portal);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row || !password_verify($password, $row["password_hash"])) {
    exit("Wrong email or password.");
}

if ($row["approved"] == 0) {
    if ($portal == "admin") {
        $admins = $conn->query("SELECT id FROM accounts WHERE portal='admin' AND approved=1");
        if (!$admins->fetch_assoc()) {
            $_SESSION["first"] = $row["id"];
            exit("first");
        }
    }
    exit("Your account is waiting for admin confirmation.");
}

session_regenerate_id(true);
$_SESSION[$portal]["id"] = $row["id"];
$_SESSION[$portal]["last"] = time();
header("Location: " . $portal . "/dashboard.html");
exit;
