<?php
$portal = "customer";
$page = "fares.html";
require "../session.php";

$result = $conn->query("SELECT * FROM fares ORDER BY from_km");
?>
<table>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($row["from_km"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["to_km"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["rate"] ?? "") ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
