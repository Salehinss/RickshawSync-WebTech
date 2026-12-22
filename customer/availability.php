<?php
$portal = "customer";
$page = "availability.html";
require "../session.php";

$areas = $conn->query("SELECT DISTINCT area FROM rickshaws ORDER BY area");
$area = trim($_GET["area"] ?? "");
$stmt = $conn->prepare("SELECT r.*, COALESCE(s.station_name,'Unassigned') AS station_name
        FROM rickshaws r LEFT JOIN stations s ON r.station_id=s.id
        WHERE ?='' OR r.area=? ORDER BY r.rickshaw_no");
$stmt->bind_param("ss", $area, $area);
$stmt->execute();
$result = $stmt->get_result();
?>
<datalist>
    <?php while ($row = $areas->fetch_assoc()) { ?>
        <option value="<?= htmlspecialchars($row["area"]) ?>"></option>
    <?php } ?>
</datalist>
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
