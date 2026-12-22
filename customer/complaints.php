<?php
$portal = "customer";
$page = "complaints.html";
require "../session.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($action == "delete") {
        $stmt = $conn->prepare("UPDATE complaints SET withdrawn=1, action_taken=IF(action_taken='Pending','Withdrawn',action_taken)
                               WHERE id=? AND customer_id=? AND withdrawn=0");
        $stmt->bind_param("ii", $id, $userId);
        $message = "Complaint removed from your list.";
    } else {
        $number = trim($_POST["complaintRickshaw"] ?? "");
        $rider = trim($_POST["complaintRider"] ?? "");
        $details = trim($_POST["complaintDetails"] ?? "");
        if ($action != "save" || !preg_match('/^R-[0-9]{3}$/', $number) || $rider == "" || $details == "") {
            $error = "Check the rickshaw number, rider name and complaint details.";
        } elseif ($id > 0) {
            $stmt = $conn->prepare("UPDATE complaints SET rickshaw_no=?, rider_name=?, details=?, action_taken='Pending'
                                   WHERE id=? AND customer_id=? AND withdrawn=0");
            $stmt->bind_param("sssii", $number, $rider, $details, $id, $userId);
        } else {
            $stmt = $conn->prepare("INSERT INTO complaints (customer_id,customer_name,rickshaw_no,rider_name,details) VALUES (?,?,?,?,?)");
            $stmt->bind_param("issss", $userId, $me["full_name"], $number, $rider, $details);
        }
        $message = "Complaint saved.";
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

$stmt = $conn->prepare("SELECT *, DATE(created_at) AS day FROM complaints WHERE customer_id=? AND withdrawn=0 ORDER BY id DESC");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>
<table>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr data-id="<?= $row['id'] ?>" tabindex="0" ondblclick="selectRow(this)">
                <td><?= htmlspecialchars($row["day"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["rickshaw_no"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["rider_name"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["details"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["action_taken"] ?? "") ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
