<?php
$portal = "employee";
$page = "dashboard.html";
require "../session.php";

$result = $conn->query("SELECT COUNT(*) AS total FROM rickshaws");
$row = $result->fetch_assoc();
echo '<span id="rickshaws">' . $row["total"] . '</span>';

$result = $conn->query("SELECT COUNT(*) AS total FROM accounts WHERE portal='employee' AND approved=1");
$row = $result->fetch_assoc();
echo '<span id="employees">' . $row["total"] . '</span>';

$result = $conn->query("SELECT COUNT(*) AS total FROM stations");
$row = $result->fetch_assoc();
echo '<span id="stations">' . $row["total"] . '</span>';

$result = $conn->query("SELECT r.*, COALESCE(s.station_name,'Unassigned') AS station_name
        FROM rickshaws r LEFT JOIN stations s ON r.station_id=s.id ORDER BY r.id DESC LIMIT 10");
?>
<table>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($row["rickshaw_no"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["rider_name"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["nid"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["phone"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["area"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["station_name"] ?? "") ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
