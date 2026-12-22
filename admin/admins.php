<?php
$portal = "admin";
$page = "admins.html";
require "../session.php";

$type = $_GET["type"] ?? "admins";
if ($type != "admins" && $type != "confirmation") {
    $type = "admins";
}
$page .= "?type=" . $type;
$accountType = "admin";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($type == "confirmation") {
        if ($action == "approve") {
            $stmt = $conn->prepare("UPDATE accounts SET approved=1 WHERE id=? AND portal=? AND approved=0");
            $stmt->bind_param("is", $id, $accountType);
            $message = "Account confirmed. The user can now log in.";
        } elseif ($action == "reject") {
            $stmt = $conn->prepare("DELETE FROM accounts WHERE id=? AND portal=? AND approved=0");
            $stmt->bind_param("is", $id, $accountType);
            $message = "Request rejected and removed.";
        } else {
            $error = "Select a request first.";
        }
    } elseif ($action == "create" && $id == 0) {
        require "../functions.php";
        if ($error == "") {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO accounts (portal,full_name,email,phone,password_hash,approved)
                                   VALUES ('admin',?,?,?,?,1)");
            $stmt->bind_param("ssss", $name, $email, $phone, $hash);
            $message = "Admin account created.";
        }
    } elseif ($action == "delete" && $id == $userId) {
        $error = "You cannot delete your own admin account.";
    } elseif ($action == "delete") {
        $stmt = $conn->prepare("DELETE FROM accounts WHERE id=? AND portal=? AND approved=1");
        $stmt->bind_param("is", $id, $accountType);
        $message = "Account deleted.";
    } elseif ($action == "update" && $id > 0) {
        require "../functions.php";
        if ($error == "") {
            if ($password == "") {
                $stmt = $conn->prepare("UPDATE accounts SET full_name=?, email=?, phone=?
                                       WHERE id=? AND portal=? AND approved=1");
                $stmt->bind_param("sssis", $name, $email, $phone, $id, $accountType);
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE accounts SET full_name=?, email=?, phone=?, password_hash=?
                                       WHERE id=? AND portal=? AND approved=1");
                $stmt->bind_param("ssssis", $name, $email, $phone, $hash, $id, $accountType);
            }
            $message = "Account updated.";
        }
    } else {
        $error = "Select an account first.";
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

$approved = 1;
if ($type == "confirmation") {
    $approved = 0;
}
$stmt = $conn->prepare("SELECT id, full_name, email, phone, created_at
                        FROM accounts WHERE portal=? AND approved=? ORDER BY id DESC");
$stmt->bind_param("si", $accountType, $approved);
$stmt->execute();
$result = $stmt->get_result();
?>
<table>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr data-id="<?= $row['id'] ?>" tabindex="0" ondblclick="selectRow(this)">
                <td><?= htmlspecialchars($row["full_name"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["email"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["phone"] ?? "") ?></td>
                <td>########</td>
                <td><?= htmlspecialchars($row["created_at"] ?? "") ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
