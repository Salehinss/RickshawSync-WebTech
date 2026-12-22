<?php
$portal = "admin";
$page = "dashboard.html";
require "../session.php";

$result = $conn->query("SELECT COUNT(*) AS total FROM accounts WHERE portal='customer'");
$row = $result->fetch_assoc();
echo '<span id="customers">' . $row["total"] . '</span>';

$result = $conn->query("SELECT COUNT(*) AS total FROM accounts WHERE portal='employee' AND approved=1");
$row = $result->fetch_assoc();
echo '<span id="employees">' . $row["total"] . '</span>';

$result = $conn->query("SELECT COUNT(*) AS total FROM rickshaws");
$row = $result->fetch_assoc();
echo '<span id="rickshaws">' . $row["total"] . '</span>';

$result = $conn->query("SELECT COUNT(*) AS total FROM complaints WHERE action_taken='Pending' AND withdrawn=0");
$row = $result->fetch_assoc();
echo '<span id="pending">' . $row["total"] . '</span>';

$result = $conn->query("SELECT b.*, COALESCE(r.rickshaw_no,b.rickshaw_no) AS number
            FROM bookings b LEFT JOIN rickshaws r ON b.rickshaw_id=r.id ORDER BY b.id DESC");
?>
<table>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($row["customer_name"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["booking_date"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["area"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["number"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["pickup"] ?? "") ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
