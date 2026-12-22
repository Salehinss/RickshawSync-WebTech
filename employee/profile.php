<?php
$portal = "employee";
$page = "profile.html";
require "../session.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $accountType = $portal;
    $id = $userId;
    if ($action != "update") {
        $error = "Choose Update Profile.";
    } else {
        require "../functions.php";
        if ($error == "") {
            if ($password == "") {
                $stmt = $conn->prepare("UPDATE accounts SET full_name=?, email=?, phone=?, job_role=?
                                       WHERE id=? AND portal=? AND approved=1");
                $stmt->bind_param("ssssis", $name, $email, $phone, $role, $id, $accountType);
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE accounts SET full_name=?, email=?, phone=?, job_role=?, password_hash=?
                                       WHERE id=? AND portal=? AND approved=1");
                $stmt->bind_param("sssssis", $name, $email, $phone, $role, $hash, $id, $accountType);
            }
            $message = "Account updated.";
        }
    }

    if ($error == "") {
        if (!$stmt->execute()) {
            $error = "Could not save the record. Check the details.";
        } else {
            $result = $conn->query("SELECT ROW_COUNT() AS changed");
            $row = $result->fetch_assoc();
            if ($row["changed"] == 0) {
                $error = "No change was saved. Check the selected record.";
            }
        }
    }

    if ($error != "") {
        $_SESSION[$portal]["message"] = $error;
        $_SESSION[$portal]["status"] = "error";
    } else {
        $_SESSION[$portal]["message"] = $message;
        $_SESSION[$portal]["status"] = "success";
    }
    header("Location: " . $page);
    exit;
}

?>
<span id="name"><?= htmlspecialchars($me["full_name"]) ?></span>
<span id="email"><?= htmlspecialchars($me["email"]) ?></span>
<span id="phone"><?= htmlspecialchars($me["phone"]) ?></span>
<span id="role"><?= htmlspecialchars($me["job_role"]) ?></span>
