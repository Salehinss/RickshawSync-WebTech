<?php
$portal = "admin";
$page = "fares.html";
require "../session.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $from = trim($_POST["fareFrom"] ?? "");
    $to = trim($_POST["fareTo"] ?? "");
    $rate = trim($_POST["fareRate"] ?? "");

    if ($action == "delete") {
        $stmt = $conn->prepare("DELETE FROM fares WHERE id=?");
        $stmt->bind_param("i", $id);
        $message = "Fare deleted.";
    } elseif ($action != "save" || !is_numeric($from) || !is_numeric($to) || !is_numeric($rate)
              || !preg_match('/^[0-9]+([.][0-9]{1,2})?$/', $from)
              || !preg_match('/^[0-9]+([.][0-9]{1,2})?$/', $to)
              || $from < 0 || $to > 10 || $to <= $from || $rate < 10 || $rate > 200) {
        $error = "Check distances (0 to 10 km) and rate (10 to 200).";
    } else {
        $stmt = $conn->prepare("SELECT id FROM fares WHERE from_km < ? AND to_km > ? AND id != ?");
        $stmt->bind_param("ddi", $to, $from, $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->fetch_assoc()) {
            $error = "This distance range overlaps an existing fare.";
        } elseif ($id > 0) {
            $stmt = $conn->prepare("UPDATE fares SET from_km=?, to_km=?, rate=? WHERE id=?");
            $stmt->bind_param("dddi", $from, $to, $rate, $id);
        } else {
            $stmt = $conn->prepare("INSERT INTO fares (from_km,to_km,rate) VALUES (?,?,?)");
            $stmt->bind_param("ddd", $from, $to, $rate);
        }
        $message = "Fare saved.";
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

$result = $conn->query("SELECT * FROM fares ORDER BY from_km");
?>
<table>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr data-id="<?= $row['id'] ?>" tabindex="0" ondblclick="selectRow(this)">
                <td><?= htmlspecialchars($row["from_km"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["to_km"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["rate"] ?? "") ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
