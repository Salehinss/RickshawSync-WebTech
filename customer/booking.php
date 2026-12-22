<?php
$portal = "customer";
$page = "booking.html";
require "../session.php";

$result = $conn->query("SELECT CURDATE() + INTERVAL 1 DAY AS tomorrow");
$row = $result->fetch_assoc();
$tomorrow = $row["tomorrow"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = trim($_POST["bookingDate"] ?? "");
    $pickup = trim($_POST["bookingPickup"] ?? "");
    $rickshawId = (int) ($_POST["bookingRickshaw"] ?? 0);

    if ($action == "delete") {
        $stmt = $conn->prepare("DELETE FROM bookings WHERE id=? AND customer_id=?");
        $stmt->bind_param("ii", $id, $userId);
        $message = "Booking deleted.";
    } else {
        $day = DateTime::createFromFormat("Y-m-d", $date);
        $stmt = $conn->prepare("SELECT rickshaw_no, area FROM rickshaws WHERE id=?");
        $stmt->bind_param("i", $rickshawId);
        $stmt->execute();
        $rickshaw = $stmt->get_result()->fetch_assoc();

        $stmt = $conn->prepare("SELECT id FROM bookings WHERE booking_date=? AND rickshaw_id=? AND id!=?");
        $stmt->bind_param("sii", $date, $rickshawId, $id);
        $stmt->execute();
        $booked = $stmt->get_result()->fetch_assoc();

        if (!$day || $day->format("Y-m-d") != $date || $date < $tomorrow) {
            $error = "Select a date after today.";
        } elseif ($booked) {
            $error = "This rickshaw is already booked on that date.";
        } elseif ($action != "save" || !$rickshaw || $pickup == "") {
            $error = "Choose a registered rickshaw and enter a pickup address.";
        } else {
            $number = $rickshaw["rickshaw_no"];
            $area = $rickshaw["area"];
            if ($id > 0) {
                $stmt = $conn->prepare("UPDATE bookings SET booking_date=?, rickshaw_id=?, rickshaw_no=?, area=?, pickup=?
                                        WHERE id=? AND customer_id=?");
                $stmt->bind_param("sisssii", $date, $rickshawId, $number, $area, $pickup, $id, $userId);
            } else {
                $stmt = $conn->prepare("INSERT INTO bookings (customer_id,customer_name,booking_date,rickshaw_id,rickshaw_no,area,pickup)
                                        VALUES (?,?,?,?,?,?,?)");
                $stmt->bind_param("ississs", $userId, $me["full_name"], $date, $rickshawId, $number, $area, $pickup);
            }
            $message = "Whole-day booking confirmed.";
        }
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

$rickshaws = $conn->query("SELECT id, rickshaw_no, area FROM rickshaws ORDER BY rickshaw_no");
$stmt = $conn->prepare("SELECT b.*, COALESCE(r.rickshaw_no,b.rickshaw_no) AS number
            FROM bookings b LEFT JOIN rickshaws r ON b.rickshaw_id=r.id WHERE b.customer_id=? ORDER BY b.id DESC");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>
<span id="tomorrow"><?= $tomorrow ?></span>
<select>
    <option value="">Select Rickshaw</option>
    <?php while ($row = $rickshaws->fetch_assoc()) { ?>
        <option value="<?= $row["id"] ?>" data-area="<?= htmlspecialchars($row["area"]) ?>">
            <?= htmlspecialchars($row["rickshaw_no"] . " - " . $row["area"]) ?>
        </option>
    <?php } ?>
</select>
<table>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr data-id="<?= $row['id'] ?>" tabindex="0" ondblclick="selectRow(this)">
                <td><?= htmlspecialchars($row["booking_date"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["area"] ?? "") ?></td>
                <td data-value="<?= $row['rickshaw_id'] ?? '' ?>"><?= htmlspecialchars($row["number"] ?? "") ?></td>
                <td><?= htmlspecialchars($row["pickup"] ?? "") ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
