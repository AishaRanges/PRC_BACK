<?php
require 'database.php';

if(isset($_POST['file_name'])) {

    $fileName = $_POST['file_name'];

    // Delete from uploads folder
    $filePath = "uploads/" . $fileName;
    if(file_exists($filePath)){
        unlink($filePath);
    }

    // Delete from database
    $stmt = $conn->prepare("DELETE FROM templates WHERE file_name = ?");
    $stmt->bind_param("s", $fileName);
    $stmt->execute();

    echo json_encode(['success'=>true]);
}
?>


