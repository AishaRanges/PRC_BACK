<?php
require_once 'database.php';

// Handle form submission for certificate generation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $certificate_number = $_POST['certificate_number'];
    $issued_date = $_POST['issued_date'];
    $location = $_POST['location'];
    $remarks = $_POST['remarks'];
    $officials = $_POST['officials'];

    // Insert certificate
    $stmt = $conn->prepare("INSERT INTO certificates (certificate_number, issued_date, location, remarks) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('ssss', $certificate_number, $issued_date, $location, $remarks);
    $stmt->execute();
    $certificate_id = $stmt->insert_id;
    $stmt->close();

    // Handle officials and signatures
    foreach ($officials as $idx => $official) {
        $name = $official['name'];
        $designation = $official['designation'];
        $signature_data = $official['signature_data'];
        // Save signature image
        $signature_path = null;
        if ($signature_data) {
            $signature_data = preg_replace('/^data:image\/(png|jpg|jpeg);base64,/', '', $signature_data);
            $signature_data = str_replace(' ', '+', $signature_data);
            $signature_bin = base64_decode($signature_data);
            $signature_path = "signatures/cert_{$certificate_id}_official_{$idx}.png";
            if (!is_dir('signatures')) mkdir('signatures');
            file_put_contents($signature_path, $signature_bin);
        }
        // Insert official
        $stmt = $conn->prepare("INSERT INTO certificate_officials (certificate_id, name, designation, signature_path) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('isss', $certificate_id, $name, $designation, $signature_path);
        $stmt->execute();
        $stmt->close();
    }

    // Redirect to PDF generation
    header("Location: generate_certificate_pdf.php?id=$certificate_id");
    exit;
}
?>