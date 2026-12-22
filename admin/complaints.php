<?php
$portal = "admin";
$page = "complaints.html";
require "../session.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $status = $_POST["inputStatus"] ?? "";
    if ($action != "update" || ($status != "Pending" && $status != "Resolved" && $status != "Rejected")) {
        $error = "Choose an action for the selected complaint.";
    } else {
        $stmt = $conn->prepare("UPDATE complaints SET action_taken=? WHERE id=?");
        $stmt->bind_param("si", $status, $id);
        $message = "Complaint action updated.";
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

$result = $conn->query("SELECT *, DATE(created_at) AS day FROM complaints ORDER BY id DESC");
?>
<table>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr data-id="<?= $row['id'] ?>" tabindex="0" ondblclick="selectRow(this)">
                <td><?= htmlspecialchars($row["day"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["customer_name"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["rickshaw_no"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["rider_name"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["details"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["action_taken"] ?? "") ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
