<?php
require_once __DIR__ . "/../config/db.php";

$sql = "SELECT fname, lname FROM admissions";
$result = mysqli_query($conn, $sql);

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

mysqli_close($conn);

// Return data (JSON)
header("Content-Type: application/json");
echo json_encode($data);
include "../"
