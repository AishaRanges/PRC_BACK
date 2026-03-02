<?php
include __DIR__ . '/config/database.php';

if (!isset($_GET['cert']) || empty($_GET['cert'])) {
    die("No certificate number provided.");
}

$cert_no = $_GET['cert'];

$stmt = $conn->prepare("SELECT * FROM certificates WHERE certificate_no = ?");
$stmt->bind_param("s", $cert_no);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Certificate Verification</title>
</head>
<body>

<?php
if ($result->num_rows > 0) {
    echo "<h2 style='color:green;'>✅ Valid Certificate</h2>";
    echo "<p>Certificate No: <strong>$cert_no</strong></p>";
} else {
    echo "<h2 style='color:red;'>❌ Invalid Certificate</h2>";
}
?>

</body>
</html>