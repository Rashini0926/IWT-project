<?php
    require 'configer.php';

    $id = $_POST["id"]; 

    $sql = "DELETE FROM report_to_technician WHERE id='$id'";

    if($conn->query($sql)) {
        header("Location: page2.php");
        exit();
    } else {
        echo "Delete failed: " . $conn->error;
    }

    $conn->close();
?>