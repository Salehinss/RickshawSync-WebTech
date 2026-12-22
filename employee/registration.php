<?php
$portal = "employee";
$page = "registration.html";
require "../session.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($action == "delete") {
        $stmt = $conn->prepare("DELETE FROM rickshaws WHERE id=?");
        $stmt->bind_param("i", $id);
        $message = "Rickshaw deleted.";
    } else {
        $number = trim($_POST["rickNo"] ?? "");
        $name = trim($_POST["riderName"] ?? "");
        $nid = trim($_POST["riderNid"] ?? "");
        $phone = trim($_POST["riderPhn"] ?? "");
        $area = trim($_POST["riderArea"] ?? "");
        $station = (int) trim($_POST["station"] ?? "");

        $stmt = $conn->prepare("SELECT id FROM rickshaws WHERE rickshaw_no=? AND id!=?");
        $stmt->bind_param("si", $number, $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->fetch_assoc()) {
            $error = "This rickshaw number already exists.";
        } elseif ($action != "save" || $name == "" || $area == "" || $station < 1) {
            $error = "Enter the rider, area and station.";
        } elseif (!preg_match('/^R-[0-9]{3}$/', $number)) {
            $error = "Use a rickshaw number like R-101.";
        } elseif (!preg_match('/^([0-9]{10}|[0-9]{13}|[0-9]{17})$/', $nid) || !preg_match('/^01[0-9]{9}$/', $phone)) {
            $error = "Check the rider NID and phone number.";
        } elseif ($id > 0) {
            $stmt = $conn->prepare("UPDATE rickshaws SET rickshaw_no=?,rider_name=?,nid=?,phone=?,area=?,station_id=? WHERE id=?");
            $stmt->bind_param("sssssii", $number, $name, $nid, $phone, $area, $station, $id);
        } else {
            $stmt = $conn->prepare("INSERT INTO rickshaws (rickshaw_no,rider_name,nid,phone,area,station_id) VALUES (?,?,?,?,?,?)");
            $stmt->bind_param("sssssi", $number, $name, $nid, $phone, $area, $station);
        }
        $message = "Rickshaw saved.";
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

$stations = $conn->query("SELECT id, station_name FROM stations ORDER BY station_name");
$result = $conn->query("SELECT r.*, COALESCE(s.station_name,'Unassigned') AS station_name
                       FROM rickshaws r LEFT JOIN stations s ON r.station_id=s.id ORDER BY r.id DESC");
?>
<select>
    <option value="">Select Charging Station</option>
    <?php while ($station = $stations->fetch_assoc()) { ?>
        <option value="<?= $station["id"] ?>"><?= htmlspecialchars($station["station_name"]) ?></option>
    <?php } ?>
</select>
<table>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr data-id="<?= $row['id'] ?>" tabindex="0" ondblclick="selectRow(this)">
                <td><?= htmlspecialchars($row["rickshaw_no"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["rider_name"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["nid"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["phone"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["area"] ?? "") ?></td>
                <td data-value="<?= $row['station_id'] ?? '' ?>"><?= htmlspecialchars($row["station_name"] ?? "") ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
