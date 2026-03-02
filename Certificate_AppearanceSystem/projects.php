<?php
session_start();
require 'database.php';

// Handle Add Project
if (isset($_POST['add_project'])) {
    $client = $_POST['client'];
    $title = $_POST['title'];
    $budget = $_POST['budget'];
    $downpayment = $_POST['downpayment'];
    $balance = $_POST['balance'];
    $payment_status = $_POST['payment_status'];
    $project_status = $_POST['project_status'];
    $date_started = $_POST['date_started'];
    $sql = "INSERT INTO projects (client, title, budget, downpayment, balance, payment_status, project_status, date_started) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdddsss", $client, $title, $budget, $downpayment, $balance, $payment_status, $project_status, $date_started);
    $stmt->execute();
    $stmt->close();
    header("Location: projects.php");
    exit;
}

// Handle Edit Project
if (isset($_POST['edit_project'])) {
    $id = $_POST['id'];
    $client = $_POST['client'];
    $title = $_POST['title'];
    $budget = $_POST['budget'];
    $downpayment = $_POST['downpayment'];
    $balance = $_POST['balance'];
    $payment_status = $_POST['payment_status'];
    $project_status = $_POST['project_status'];
    $date_started = $_POST['date_started'];
    $sql = "UPDATE projects SET client=?, title=?, budget=?, downpayment=?, balance=?, payment_status=?, project_status=?, date_started=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdddsssi", $client, $title, $budget, $downpayment, $balance, $payment_status, $project_status, $date_started, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: projects.php");
    exit;
}

// Handle Delete Project
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM projects WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: projects.php");
    exit;
}

// Export Excel
if (isset($_POST['export_excel'])) {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="projects_export_' . date('Ymd_His') . '.xls"');
    echo "<table border='1'>";
    echo "<tr><th>Client</th><th>Project Title</th><th>Budget</th><th>Downpayment</th><th>Balance</th><th>Payment Status</th><th>Project Status</th><th>Date Started</th></tr>";
    $result = $conn->query("SELECT * FROM projects ORDER BY id DESC");
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['client']) . "</td>";
        echo "<td>" . htmlspecialchars($row['title']) . "</td>";
        echo "<td>₱" . number_format($row['budget'], 2) . "</td>";
        echo "<td>₱" . number_format($row['downpayment'], 2) . "</td>";
        echo "<td>₱" . number_format($row['balance'], 2) . "</td>";
        echo "<td>" . htmlspecialchars($row['payment_status']) . "</td>";
        echo "<td>" . htmlspecialchars($row['project_status']) . "</td>";
        echo "<td>" . htmlspecialchars($row['date_started']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    exit;
}
// Export Word
if (isset($_POST['export_word'])) {
    header('Content-Type: application/vnd.ms-word');
    header('Content-Disposition: attachment; filename="projects_export_' . date('Ymd_His') . '.doc"');
    echo "<html><body><table border='1'>";
    echo "<tr><th>Client</th><th>Project Title</th><th>Budget</th><th>Downpayment</th><th>Balance</th><th>Payment Status</th><th>Project Status</th><th>Date Started</th></tr>";
    $result = $conn->query("SELECT * FROM projects ORDER BY id DESC");
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['client']) . "</td>";
        echo "<td>" . htmlspecialchars($row['title']) . "</td>";
        echo "<td>₱" . number_format($row['budget'], 2) . "</td>";
        echo "<td>₱" . number_format($row['downpayment'], 2) . "</td>";
        echo "<td>₱" . number_format($row['balance'], 2) . "</td>";
        echo "<td>" . htmlspecialchars($row['payment_status']) . "</td>";
        echo "<td>" . htmlspecialchars($row['project_status']) . "</td>";
        echo "<td>" . htmlspecialchars($row['date_started']) . "</td>";
        echo "</tr>";
    }
    echo "</table></body></html>";
    exit;
}
// Fetch Projects
$projects = [];
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$payment_status = isset($_GET['payment_status']) ? $_GET['payment_status'] : '';
$project_status = isset($_GET['project_status']) ? $_GET['project_status'] : '';
$where = [];
if ($search !== '') {
    $search_esc = $conn->real_escape_string($search);
    $where[] = "(client LIKE '%$search_esc%' OR title LIKE '%$search_esc%')";
}
if ($payment_status !== '') {
    $payment_status_esc = $conn->real_escape_string($payment_status);
    $where[] = "payment_status = '$payment_status_esc'";
}
if ($project_status !== '') {
    $project_status_esc = $conn->real_escape_string($project_status);
    $where[] = "project_status = '$project_status_esc'";
}
$where_sql = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';
$result = $conn->query("SELECT * FROM projects $where_sql ORDER BY id DESC");
while ($row = $result->fetch_assoc()) {
    $projects[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Projects Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
<div class="flex h-screen">
    <!-- Sidebar -->
    <div class="w-64 bg-white shadow-lg flex flex-col justify-between">
        <div>
            <div class="p-6 border-b">
                <h2 class="text-xl font-bold text-blue-900">Project Manager</h2>
            </div>
            <nav class="p-4 space-y-2">
                <a href="#" class="flex items-center p-2 hover:bg-gray-100 rounded-lg">
                    <i class="fas fa-chart-line mr-2"></i> Overview
                </a>
                <a href="projects.php" class="flex items-center p-2 bg-blue-100 rounded-lg text-blue-900 font-semibold">
                    <i class="fas fa-folder mr-2"></i> Projects
                </a>
                <a href="#" class="flex items-center p-2 hover:bg-gray-100 rounded-lg">
                    <i class="fas fa-dollar-sign mr-2"></i> Income Monitoring
                </a>
                <a href="#" class="flex items-center p-2 hover:bg-gray-100 rounded-lg">
                    <i class="fas fa-cog mr-2"></i> Settings
                </a>
                <a href="#" class="flex items-center p-2 hover:bg-gray-100 rounded-lg">
                    <i class="fas fa-info-circle mr-2"></i> About
                </a>
            </nav>
        </div>
        <div class="p-4 border-t">
            <a href="logout.php" class="flex items-center text-red-600">
                <i class="fas fa-sign-out-alt mr-2"></i> Sign Out
            </a>
        </div>
    </div>
    <!-- Main Content -->
    <div class="flex-1 p-8 overflow-y-auto">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold">Projects</h1>
                <p class="text-gray-600">Manage your client projects and track their progress.</p>
            </div>
            <div class="space-x-2">
                <form method="post" action="projects.php" style="display:inline">
                    <button type="submit" name="export_excel" class="bg-white border px-4 py-2 rounded shadow text-sm">Export Excel</button>
                </form>
                <form method="post" action="projects.php" style="display:inline">
                    <button type="submit" name="export_word" class="bg-white border px-4 py-2 rounded shadow text-sm">Export Word</button>
                </form>
                <button onclick="openAddModal()" class="bg-black text-white px-4 py-2 rounded shadow text-sm">+ Add Project</button>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center mb-4">
                <form method="get" action="projects.php" class="flex flex-1 mr-4">
                    <input type="text" name="search" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" placeholder="Search projects, clients..." class="border p-2 rounded flex-1">
                    <button type="submit" class="ml-2 px-4 py-2 bg-blue-600 text-white rounded">Search</button>
                </form>
                <form method="get" action="projects.php" class="mr-2">
                    <input type="hidden" name="search" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <select name="payment_status" class="border p-2 rounded" onchange="this.form.submit()">
                        <option value="">All Payment Status</option>
                        <option value="Paid" <?php echo (isset($_GET['payment_status']) && $_GET['payment_status'] === 'Paid') ? 'selected' : ''; ?>>Paid</option>
                        <option value="Partially Paid" <?php echo (isset($_GET['payment_status']) && $_GET['payment_status'] === 'Partially Paid') ? 'selected' : ''; ?>>Partially Paid</option>
                        <option value="Unpaid" <?php echo (isset($_GET['payment_status']) && $_GET['payment_status'] === 'Unpaid') ? 'selected' : ''; ?>>Unpaid</option>
                    </select>
                </form>
                <form method="get" action="projects.php">
                    <input type="hidden" name="search" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <input type="hidden" name="payment_status" value="<?php echo isset($_GET['payment_status']) ? htmlspecialchars($_GET['payment_status']) : ''; ?>">
                    <select name="project_status" class="border p-2 rounded" onchange="this.form.submit()">
                        <option value="">All Project Status</option>
                        <option value="Completed" <?php echo (isset($_GET['project_status']) && $_GET['project_status'] === 'Completed') ? 'selected' : ''; ?>>Completed</option>
                        <option value="Ongoing" <?php echo (isset($_GET['project_status']) && $_GET['project_status'] === 'Ongoing') ? 'selected' : ''; ?>>Ongoing</option>
                        <option value="Cancelled" <?php echo (isset($_GET['project_status']) && $_GET['project_status'] === 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </form>
            </div>
            <table class="min-w-full bg-white border">
                <thead>
                    <tr>
                        <th class="py-2 border">Client</th>
                        <th class="py-2 border">Project Title</th>
                        <th class="py-2 border">Budget</th>
                        <th class="py-2 border">Downpayment</th>
                        <th class="py-2 border">Balance</th>
                        <th class="py-2 border">Payment Status</th>
                        <th class="py-2 border">Project Status</th>
                        <th class="py-2 border">Date Started</th>
                        <th class="py-2 border">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($projects as $project): ?>
                    <tr>
                        <td class="py-2 border text-center"><?php echo htmlspecialchars($project['client']); ?></td>
                        <td class="py-2 border text-center"><?php echo htmlspecialchars($project['title']); ?></td>
                        <td class="py-2 border text-right">₱<?php echo number_format($project['budget'], 2); ?></td>
                        <td class="py-2 border text-right">₱<?php echo number_format($project['downpayment'], 2); ?></td>
                        <td class="py-2 border text-right">₱<?php echo number_format($project['balance'], 2); ?></td>
                        <td class="py-2 border text-center">
                            <?php if ($project['payment_status'] === 'Paid'): ?>
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Paid</span>
                            <?php elseif ($project['payment_status'] === 'Partially Paid'): ?>
                                <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">Partially Paid</span>
                            <?php else: ?>
                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">Unpaid</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-2 border text-center">
                            <?php if ($project['project_status'] === 'Completed'): ?>
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Completed</span>
                            <?php elseif ($project['project_status'] === 'Ongoing'): ?>
                                <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">Ongoing</span>
                            <?php else: ?>
                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">Cancelled</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-2 border text-center"><?php echo htmlspecialchars($project['date_started']); ?></td>
                        <td class="py-2 border text-center">
                            <button onclick="openEditModal(<?php echo $project['id']; ?>, '<?php echo htmlspecialchars($project['client'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($project['title'], ENT_QUOTES); ?>', '<?php echo $project['budget']; ?>', '<?php echo $project['downpayment']; ?>', '<?php echo $project['balance']; ?>', '<?php echo htmlspecialchars($project['payment_status'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($project['project_status'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($project['date_started'], ENT_QUOTES); ?>')" class="text-blue-600 hover:underline mr-2"><i class="fas fa-edit"></i></button>
                            <a href="?delete=<?php echo $project['id']; ?>" onclick="return confirm('Delete this project?')" class="text-red-600 hover:underline"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <!-- Word Type Projects Cards -->
        <div class="bg-white rounded-xl shadow p-6 mt-8">
            <h2 class="text-xl font-bold mb-4">Projects Print Layout (Editable)</h2>
            <div class="mb-4">
                <div class="flex flex-row space-x-2">
                    <button onclick="addProjectBox()" class="px-4 py-2 bg-green-600 text-white rounded shadow">+ Add Project</button>
                    <button onclick="promptDeleteProjectBox()" class="px-4 py-2 bg-red-600 text-white rounded shadow">Delete</button>
                    <button onclick="promptEditProjectBox()" class="px-4 py-2 bg-blue-600 text-white rounded shadow">Edit</button>
                </div>
            </div>
            <div id="projectBoxContainer" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php for ($i = 1; $i <= 3; $i++): ?>
                <div class="project-box border rounded-lg p-4 flex flex-col items-start shadow print:border-black print:shadow-none transition duration-200 hover:shadow-2xl hover:scale-105 hover:border-blue-500 active:bg-blue-50" style="min-height:320px; cursor:pointer;" onclick="chooseExportType(<?php echo $i; ?>)">
                    <div class="flex items-center mb-2 w-full">
                        <span class="inline-block bg-blue-100 text-blue-800 text-xs font-bold mr-2 px-2.5 py-0.5 rounded-full">Project <?php echo $i; ?></span>
                        <span class="font-semibold text-lg ml-2">&nbsp;</span>
                    </div>
                    <div class="mb-1">&nbsp;</div>
                    <div class="mb-1">&nbsp;</div>
                    <div class="mb-1">&nbsp;</div>
                    <div class="mb-1">&nbsp;</div>
                    <div class="mb-1">&nbsp;</div>
                    <div class="mb-1">&nbsp;</div>
                    <div class="mb-1">&nbsp;</div>
                </div>
                <?php endfor; ?>
            </div>
            <div id="wordLayoutModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center hidden z-50">
                <div class="bg-white p-12 rounded-xl shadow-lg w-full max-w-2xl relative print:shadow-none print:rounded-none print:p-0" id="wordLayoutDoc" contenteditable="true" style="font-family: 'Times New Roman', Times, serif; min-height:700px;">
                    <h2 class="text-2xl font-bold mb-6 text-center underline">Project Document</h2>
                    <div class="mb-6" style="min-height: 400px;">
                        <div contenteditable="true" style="outline:none; min-height: 2em; margin-bottom: 1em;"></div>
                        <div contenteditable="true" style="outline:none; min-height: 2em; margin-bottom: 1em;"></div>
                        <div contenteditable="true" style="outline:none; min-height: 2em; margin-bottom: 1em;"></div>
                        <div contenteditable="true" style="outline:none; min-height: 2em; margin-bottom: 1em;"></div>
                        <div contenteditable="true" style="outline:none; min-height: 2em; margin-bottom: 1em;"></div>
                        <div contenteditable="true" style="outline:none; min-height: 2em; margin-bottom: 1em;"></div>
                        <div contenteditable="true" style="outline:none; min-height: 2em; margin-bottom: 1em;"></div>
                        <div contenteditable="true" style="outline:none; min-height: 2em; margin-bottom: 1em;"></div>
                    </div>
                    <div class="flex justify-end mt-8 print:hidden">
                        <button type="button" onclick="closeWordLayoutModal()" class="px-4 py-2 bg-gray-300 rounded mr-2">Close</button>
                    </div>
                    <button onclick="closeWordLayoutModal()" class="absolute top-2 right-2 text-gray-500 hover:text-black print:hidden">&times;</button>
                </div>
            </div>
            <script>
            // Enable selection for delete/edit
            let selectedProjectBox = null;
            function promptDeleteProjectBox() {
                clearProjectBoxSelection();
                alert('Click a project box to delete.');
                const boxes = document.querySelectorAll('#projectBoxContainer .project-box');
                boxes.forEach(box => {
                    box.classList.add('ring-4', 'ring-red-400', 'cursor-pointer');
                    box.addEventListener('click', handleDeleteBox, { once: true });
                });
            }
            function handleDeleteBox(e) {
                e.stopPropagation();
                const box = e.currentTarget;
                if (confirm('Delete this project box?')) {
                    box.remove();
                }
                clearProjectBoxSelection();
            }
            function promptEditProjectBox() {
                clearProjectBoxSelection();
                alert('Click a project box to edit.');
                const boxes = document.querySelectorAll('#projectBoxContainer .project-box');
                boxes.forEach(box => {
                    box.classList.add('ring-4', 'ring-blue-400', 'cursor-pointer');
                    box.addEventListener('click', handleEditBox, { once: true });
                });
            }
            function handleEditBox(e) {
                e.stopPropagation();
                const box = e.currentTarget;
                let newTitle = prompt('Edit Project Title:', box.querySelector('span.font-bold, span.font-semibold')?.innerText || '');
                if (newTitle !== null && newTitle.trim() !== '') {
                    let label = box.querySelector('span.font-bold, span.font-semibold');
                    if (label) label.innerText = newTitle;
                }
                clearProjectBoxSelection();
            }
            function clearProjectBoxSelection() {
                const boxes = document.querySelectorAll('#projectBoxContainer .project-box');
                boxes.forEach(box => {
                    box.classList.remove('ring-4', 'ring-red-400', 'ring-blue-400');
                    box.replaceWith(box.cloneNode(true)); // Remove all event listeners
                });
            }
            function addProjectBox() {
                var container = document.getElementById('projectBoxContainer');
                var count = container.children.length + 1;
                var div = document.createElement('div');
                div.className = 'project-box border rounded-lg p-4 flex flex-col items-start shadow print:border-black print:shadow-none transition duration-200 hover:shadow-2xl hover:scale-105 hover:border-blue-500 active:bg-blue-50';
                div.style = 'min-height:320px; cursor:pointer;';
                div.setAttribute('onclick', 'chooseExportType(' + count + ')');
                div.innerHTML = `
                    <div class="flex items-center mb-2 w-full">
                        <span class="inline-block bg-blue-100 text-blue-800 text-xs font-bold mr-2 px-2.5 py-0.5 rounded-full">Project ${count}</span>
                        <span class="font-semibold text-lg ml-2">&nbsp;</span>
                    </div>
                    <div class="mb-1">&nbsp;</div>
                    <div class="mb-1">&nbsp;</div>
                    <div class="mb-1">&nbsp;</div>
                    <div class="mb-1">&nbsp;</div>
                    <div class="mb-1">&nbsp;</div>
                    <div class="mb-1">&nbsp;</div>
                    <div class="mb-1">&nbsp;</div>
                `;
                container.appendChild(div);
            }
                function chooseExportType(projectNum) {
                    const type = prompt('Export as Word or Excel? Type "word" or "excel".');
                    if (!type) return; // Cancelled or empty input, do nothing
                    if (type.toLowerCase() === 'excel') {
                        exportExcelDoc(projectNum);
                    } else if (type.toLowerCase() === 'word') {
                        exportWordDocAndPrint(projectNum);
                    } // else do nothing for invalid input
                }
                function exportWordDocAndPrint(projectNum) {
                    var content = `
                        <html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:w='urn:schemas-microsoft-com:office:word' xmlns='http://www.w3.org/TR/REC-html40'>
                        <head><title>Project Document</title>
                        <script>
                        window.onload = function() { window.print(); };
                        <\/script>
                        </head><body>
                        <h2 style='text-align:center;text-decoration:underline;'>Project Document</h2>
                        <br><br>
                        <table style='width:100%;font-size:18px;font-family:Times New Roman;'>
                            <tr><td style='width:30%;font-weight:bold;'>Project</td><td>Project " + projectNum + "</td></tr>
                            <tr><td style='width:30%;font-weight:bold;'>Project Title</td><td>&nbsp;</td></tr>
                            <tr><td style='width:30%;font-weight:bold;'>Client</td><td>&nbsp;</td></tr>
                            <tr><td style='width:30%;font-weight:bold;'>Budget</td><td>&nbsp;</td></tr>
                            <tr><td style='width:30%;font-weight:bold;'>Downpayment</td><td>&nbsp;</td></tr>
                            <tr><td style='width:30%;font-weight:bold;'>Balance</td><td>&nbsp;</td></tr>
                            <tr><td style='width:30%;font-weight:bold;'>Payment Status</td><td>&nbsp;</td></tr>
                            <tr><td style='width:30%;font-weight:bold;'>Project Status</td><td>&nbsp;</td></tr>
                            <tr><td style='width:30%;font-weight:bold;'>Date Started</td><td>&nbsp;</td></tr>
                        </table>
                        </body></html>
                    `;
                    var blob = new Blob([content], { type: 'application/msword' });
                    var url = URL.createObjectURL(blob);
                    var a = document.createElement('a');
                    a.href = url;
                    a.download = 'Project_' + projectNum + '.doc';
                    document.body.appendChild(a);
                    a.click();
                    setTimeout(function() {
                        document.body.removeChild(a);
                        window.URL.revokeObjectURL(url);
                    }, 0);
                }
                function exportExcelDoc(projectNum) {
                    var content = `
                        <table border='1'>
                            <tr><th>Project</th><th>Project Title</th><th>Client</th><th>Budget</th><th>Downpayment</th><th>Balance</th><th>Payment Status</th><th>Project Status</th><th>Date Started</th></tr>
                            <tr><td>Project ${projectNum}</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                        </table>
                    `;
                    var blob = new Blob([content], { type: 'application/vnd.ms-excel' });
                    var url = URL.createObjectURL(blob);
                    var a = document.createElement('a');
                    a.href = url;
                    a.download = 'Project_' + projectNum + '.xls';
                    document.body.appendChild(a);
                    a.click();
                    setTimeout(function() {
                        document.body.removeChild(a);
                        window.URL.revokeObjectURL(url);
                    }, 0);
                }
            </script>
            <style>
            @media print {
                body * { visibility: hidden !important; }
                #wordLayoutModal, #wordLayoutModal * { visibility: visible !important; }
                #wordLayoutModal { position: absolute !important; left: 0; top: 0; width: 100vw !important; height: auto !important; background: white !important; }
                .print\\:hidden { display: none !important; }
            }
            </style>
            <style>
            .project-box {
                transition: box-shadow 0.2s, transform 0.2s, border-color 0.2s, background 0.2s;
            }
            .project-box:hover {
                box-shadow: 0 8px 24px rgba(59,130,246,0.15), 0 1.5px 4px rgba(0,0,0,0.07);
                transform: scale(1.05);
                border-color: #3b82f6;
                background: #f0f7ff;
            }
            .project-box:active {
                background: #e0eaff;
            }
            </style>
            </div>
            <!-- Print Layout button removed as requested -->
        </div>
    </div>
</div>
<!-- Add Modal -->
<div id="addModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center hidden z-50">
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-lg relative">
        <h2 class="text-xl font-bold mb-4">Add Project</h2>
        <form method="post">
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block mb-1">Client</label>
                    <input type="text" name="client" required class="border p-2 rounded w-full">
                </div>
                <div>
                    <label class="block mb-1">Project Title</label>
                    <input type="text" name="title" required class="border p-2 rounded w-full">
                </div>
                <div>
                    <label class="block mb-1">Budget</label>
                    <input type="number" name="budget" required class="border p-2 rounded w-full">
                </div>
                <div>
                    <label class="block mb-1">Downpayment</label>
                    <input type="number" name="downpayment" required class="border p-2 rounded w-full">
                </div>
                <div>
                    <label class="block mb-1">Balance</label>
                    <input type="number" name="balance" required class="border p-2 rounded w-full">
                </div>
                <div>
                    <label class="block mb-1">Payment Status</label>
                    <select name="payment_status" required class="border p-2 rounded w-full">
                        <option value="Paid">Paid</option>
                        <option value="Partially Paid">Partially Paid</option>
                        <option value="Unpaid">Unpaid</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-1">Project Status</label>
                    <select name="project_status" required class="border p-2 rounded w-full">
                        <option value="Completed">Completed</option>
                        <option value="Ongoing">Ongoing</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-1">Date Started</label>
                    <input type="date" name="date_started" required class="border p-2 rounded w-full">
                </div>
            </div>
            <div class="flex justify-end">
                <button type="button" onclick="closeAddModal()" class="mr-2 px-4 py-2 bg-gray-300 rounded">Cancel</button>
                <button type="submit" name="add_project" class="px-4 py-2 bg-black text-white rounded">Add</button>
            </div>
        </form>
        <button onclick="closeAddModal()" class="absolute top-2 right-2 text-gray-500 hover:text-black">&times;</button>
    </div>
</div>
<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center hidden z-50">
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-lg relative">
        <h2 class="text-xl font-bold mb-4">Edit Project</h2>
        <form method="post" id="editForm">
            <input type="hidden" name="id" id="edit_id">
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block mb-1">Client</label>
                    <input type="text" name="client" id="edit_client" required class="border p-2 rounded w-full">
                </div>
                <div>
                    <label class="block mb-1">Project Title</label>
                    <input type="text" name="title" id="edit_title" required class="border p-2 rounded w-full">
                </div>
                <div>
                    <label class="block mb-1">Budget</label>
                    <input type="number" name="budget" id="edit_budget" required class="border p-2 rounded w-full">
                </div>
                <div>
                    <label class="block mb-1">Downpayment</label>
                    <input type="number" name="downpayment" id="edit_downpayment" required class="border p-2 rounded w-full">
                </div>
                <div>
                    <label class="block mb-1">Balance</label>
                    <input type="number" name="balance" id="edit_balance" required class="border p-2 rounded w-full">
                </div>
                <div>
                    <label class="block mb-1">Payment Status</label>
                    <select name="payment_status" id="edit_payment_status" required class="border p-2 rounded w-full">
                        <option value="Paid">Paid</option>
                        <option value="Partially Paid">Partially Paid</option>
                        <option value="Unpaid">Unpaid</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-1">Project Status</label>
                    <select name="project_status" id="edit_project_status" required class="border p-2 rounded w-full">
                        <option value="Completed">Completed</option>
                        <option value="Ongoing">Ongoing</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-1">Date Started</label>
                    <input type="date" name="date_started" id="edit_date_started" required class="border p-2 rounded w-full">
                </div>
            </div>
            <div class="flex justify-end">
                <button type="button" onclick="closeEditModal()" class="mr-2 px-4 py-2 bg-gray-300 rounded">Cancel</button>
                <button type="submit" name="edit_project" class="px-4 py-2 bg-black text-white rounded">Save</button>
            </div>
        </form>
        <button onclick="closeEditModal()" class="absolute top-2 right-2 text-gray-500 hover:text-black">&times;</button>
    </div>
</div>
<script>
    function openAddModal() {
        document.getElementById('addModal').classList.remove('hidden');
    }
    function closeAddModal() {
        document.getElementById('addModal').classList.add('hidden');
    }
    function openEditModal(id, client, title, budget, downpayment, balance, payment_status, project_status, date_started) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_client').value = client;
        document.getElementById('edit_title').value = title;
        document.getElementById('edit_budget').value = budget;
        document.getElementById('edit_downpayment').value = downpayment;
        document.getElementById('edit_balance').value = balance;
        document.getElementById('edit_payment_status').value = payment_status;
        document.getElementById('edit_project_status').value = project_status;
        document.getElementById('edit_date_started').value = date_started;
        document.getElementById('editModal').classList.remove('hidden');
    }
    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>
</body>
</html>


