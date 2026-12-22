<?php
if (!isset($portal)) {
    exit;
}

session_start();
require "../db.php";

$login = "../" . $portal . "-login.html";
if ($portal == "customer") {
    $login = "../index.html";
}

$userId = (int) ($_SESSION[$portal]["id"] ?? 0);
$last = $_SESSION[$portal]["last"] ?? 0;
$timeout = 1800;

$stmt = $conn->prepare("SELECT id, full_name, email, phone, job_role FROM accounts
                       WHERE id=? AND portal=? AND approved=1");
$stmt->bind_param("is", $userId, $portal);
$stmt->execute();
$result = $stmt->get_result();
$me = $result->fetch_assoc();

if (!$me || time() - $last > $timeout) {
    unset($_SESSION[$portal]);
    header("Location: " . $login . "?expired=1");
    exit;
}

$_SESSION[$portal]["last"] = time();
$id = (int) ($_POST["id"] ?? 0);
$action = $_POST["action"] ?? "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if (!isset($_GET["data"])) {
        header("Location: " . $page);
        exit;
    }

    $message = $_SESSION[$portal]["message"] ?? "";
    $status = $_SESSION[$portal]["status"] ?? "success";
    unset($_SESSION[$portal]["message"], $_SESSION[$portal]["status"]);
    echo '<p id="message" class="' . $status . '">' . htmlspecialchars($message) . '</p>';
}
