<?php
$name = trim($_POST["fullname"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$password = $_POST["password"] ?? "";
$confirm = $_POST["confirm"] ?? "";
$role = null;
$error = "";

if ($accountType == "employee") {
    $role = $_POST["role"] ?? "";
}

if ($name == "" || !preg_match('/^.{1,100}$/u', $name)) {
    $error = "Enter your full name (up to 100 characters).";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
    $error = "Enter a valid email address.";
} elseif (!preg_match('/^01[0-9]{9}$/', $phone)) {
    $error = "Enter an 11-digit phone number starting with 01.";
} elseif ($accountType == "employee" && $role != "Registration Officer"
          && $role != "Area Officer" && $role != "Verification Officer") {
    $error = "Select an employee role.";
} elseif (($id == 0 || $password != "") && (strlen(trim($password)) < 6 || strlen($password) > 72)) {
    $error = "Use a password of at least 6 characters and up to 72 bytes.";
} elseif ($password !== $confirm) {
    $error = "The passwords do not match.";
} else {
    $stmt = $conn->prepare("SELECT id FROM accounts WHERE portal=? AND email=? AND id!=?");
    $stmt->bind_param("ssi", $accountType, $email, $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->fetch_assoc()) {
        $error = "This email is already registered in this portal.";
    }
}
