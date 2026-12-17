<?php
include_once "../../../conn.php";

// Just return empty array since we don't need dropdown options anymore
echo json_encode([
    "sizes" => []
]);
?>