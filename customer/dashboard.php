<?php
$portal = "customer";
$page = "dashboard.html";
require "../session.php";

$result = $conn->query("SELECT COUNT(*) AS total FROM bookings WHERE customer_id=$userId");
$row = $result->fetch_assoc();
echo '<span id="bookings">' . $row["total"] . '</span>';

$result = $conn->query("SELECT COUNT(*) AS total FROM complaints WHERE customer_id=$userId AND withdrawn=0");
$row = $result->fetch_assoc();
echo '<span id="complaints">' . $row["total"] . '</span>';

$result = $conn->query("SELECT COUNT(*) AS total FROM donations WHERE customer_id=$userId");
$row = $result->fetch_assoc();
echo '<span id="donations">' . $row["total"] . '</span>';

$result = $conn->query("SELECT COUNT(*) AS total FROM rickshaws");
$row = $result->fetch_assoc();
echo '<span id="rickshaws">' . $row["total"] . '</span>';
