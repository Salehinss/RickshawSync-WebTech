<?php
$portal = "employee";
$page = "booking.html";
require "../session.php";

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
