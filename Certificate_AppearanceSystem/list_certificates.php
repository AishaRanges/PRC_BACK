<?php
require 'database.php';

// Fetch all certificates
$res = $conn->query("SELECT * FROM certificates ORDER BY id DESC");
$certificates = [];
while ($row = $res->fetch_assoc()) {
    $certificates[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Encoded Certificates</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="flex h-screen">
    <div class="w-64 bg-white shadow-lg flex flex-col justify-between">
        <div>
            <div class="p-6 border-b">
                <h2 class="text-xl font-bold text-blue-900">Project Manager</h2>
            </div>
            <nav class="mt-6">
                <a href="dashboard.php" class="block px-6 py-2 text-gray-700 hover:bg-blue-100">Overview</a>
                <a href="projects.php" class="block px-6 py-2 text-gray-700 hover:bg-blue-100">Projects</a>
                <a href="document_template.php" class="block px-6 py-2 text-gray-700 hover:bg-blue-100">Document Template</a>
                <a href="list_certificates.php" class="block px-6 py-2 text-blue-700 font-semibold bg-blue-50">Encoded Certificates</a>
                <a href="#" class="block px-6 py-2 text-gray-700 hover:bg-blue-100">Settings</a>
                <a href="#" class="block px-6 py-2 text-gray-700 hover:bg-blue-100">About</a>
            </nav>
        </div>
        <div class="p-6 border-t">
            <a href="logout.php" class="text-red-500 hover:underline">Sign Out</a>
        </div>
    </div>
    <div class="flex-1 p-10 overflow-y-auto">
        <h1 class="text-2xl font-bold mb-4">Encoded Certificates</h1>
        <table class="min-w-full bg-white rounded shadow">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b">ID</th>
                    <th class="py-2 px-4 border-b">Name</th>
                    <th class="py-2 px-4 border-b">Position</th>
                    <th class="py-2 px-4 border-b">Office</th>
                    <th class="py-2 px-4 border-b">Purpose</th>
                    <th class="py-2 px-4 border-b">Date Issued</th>
                    <th class="py-2 px-4 border-b">Signatory</th>
                    <th class="py-2 px-4 border-b">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($certificates as $cert): ?>
                <tr>
                    <td class="py-2 px-4 border-b"><?= $cert['id'] ?></td>
                    <td class="py-2 px-4 border-b"><?= htmlspecialchars($cert['name']) ?></td>
                    <td class="py-2 px-4 border-b"><?= htmlspecialchars($cert['position']) ?></td>
                    <td class="py-2 px-4 border-b"><?= htmlspecialchars($cert['office']) ?></td>
                    <td class="py-2 px-4 border-b"><?= htmlspecialchars($cert['purpose']) ?></td>
                    <td class="py-2 px-4 border-b"><?= htmlspecialchars($cert['date_issued']) ?></td>
                    <td class="py-2 px-4 border-b">
                        <?= htmlspecialchars($cert['signatory_name']) ?><br>
                        <span class="text-xs text-gray-500"><?= htmlspecialchars($cert['signatory_position']) ?></span><br>
                        <span class="text-xs text-gray-500"><?= htmlspecialchars($cert['signatory_office']) ?></span>
                    </td>
                    <td class="py-2 px-4 border-b">
                        <a href="generate_certificate.php?id=<?= $cert['id'] ?>" class="text-blue-600 hover:underline">View</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
