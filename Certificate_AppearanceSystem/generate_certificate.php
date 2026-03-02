<?php
include("database.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id === 0) {
    die('Invalid or missing certificate ID.');
}

$result = $conn->query("
SELECT c.certificate_no, cl.clinic_name, i.inspection_date, i.inspection_time
FROM certificates c
JOIN inspections i ON c.inspection_id = i.id
JOIN clinics cl ON i.clinic_id = cl.id
WHERE c.id = $id
");

if (!$result || $result->num_rows === 0) {
    die('Certificate not found.');
}

$data = $result->fetch_assoc();
?>

<h2 style="text-align:center;">PROFESSIONAL REGULATION COMMISSION</h2>
<h3 style="text-align:center;">CERTIFICATE OF APPEARANCE</h3>

<p>TO WHOM IT MAY CONCERN:</p>

<p>This certifies that PRC Officials conducted inspection at:</p>

<strong><?php echo $data['clinic_name']; ?></strong>

<p>Date: <?php echo $data['inspection_date']; ?></p>
<p>Time: <?php echo $data['inspection_time']; ?></p>

<p>Certificate No: <?php echo $data['certificate_no']; ?></p>
