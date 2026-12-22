<?php
$portal = "customer";
$page = "donations.html";
require "../session.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $amount = trim($_POST["amount"] ?? "");
    $note = trim($_POST["message"] ?? "");
    if (!is_numeric($amount) || $amount < 1 || $amount > 99999999) {
        $error = "Enter a valid donation amount.";
    } else {
        $stmt = $conn->prepare("INSERT INTO donations (customer_id,amount,message) VALUES (?,?,?)");
        $stmt->bind_param("ids", $userId, $amount, $note);
        $message = "Donation recorded. No payment was collected.";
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

$stmt = $conn->prepare("SELECT DATE(created_at) AS day, amount, message FROM donations WHERE customer_id=? ORDER BY id DESC");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>
<table>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($row["day"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["amount"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["message"] ?? "") ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
