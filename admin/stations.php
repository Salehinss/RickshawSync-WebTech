<?php
$portal = "admin";
$page = "stations.html";
require "../session.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($action == "delete") {
        $stmt = $conn->prepare("DELETE FROM stations WHERE id=?");
        $stmt->bind_param("i", $id);
        $message = "Station removed. Its rickshaws can be assigned a new station.";
    } else {
        $name = trim($_POST["stationName"] ?? "");
        $area = trim($_POST["stationArea"] ?? "");
        $address = trim($_POST["stationAddress"] ?? "");
        $stmt = $conn->prepare("SELECT id FROM stations WHERE station_name=? AND id!=?");
        $stmt->bind_param("si", $name, $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->fetch_assoc()) {
            $error = "This station name already exists.";
        } elseif ($action != "save" || $name == "" || $area == "" || $address == "") {
            $error = "Fill in all station details.";
        } elseif ($id > 0) {
            $stmt = $conn->prepare("UPDATE stations SET station_name=?, area=?, address=? WHERE id=?");
            $stmt->bind_param("sssi", $name, $area, $address, $id);
        } else {
            $stmt = $conn->prepare("INSERT INTO stations (station_name,area,address) VALUES (?,?,?)");
            $stmt->bind_param("sss", $name, $area, $address);
        }
        $message = "Station saved.";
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

$result = $conn->query("SELECT * FROM stations ORDER BY id DESC");
?>
<table>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr data-id="<?= $row['id'] ?>" tabindex="0" ondblclick="selectRow(this)">
                <td><?= htmlspecialchars($row["station_name"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["area"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["address"] ?? "") ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
