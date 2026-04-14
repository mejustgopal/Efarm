<?php
require_once "c:/xampp/htdocs/Efarm/config.php";
$conn = getDbConnection();
$res = mysqli_query($conn, "DESCRIBE users");
while($row = mysqli_fetch_assoc($res)) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
