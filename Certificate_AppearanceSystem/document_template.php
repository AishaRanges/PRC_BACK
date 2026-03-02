<?php
require 'database.php';

// =====================
// Handle POST Requests
// =====================
if($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Add Template
    if(isset($_POST['template_name'])){
        $templateName = $_POST['template_name'];

        // Save to DB
        $stmt = $conn->prepare("INSERT INTO templates (template_name) VALUES (?)");
        $stmt->bind_param("s", $templateName);
        $stmt->execute();

        echo json_encode(['success'=>true, 'name'=>$templateName]);
        exit;
    }

    // Add File
    if(isset($_FILES['file'])){
        $file = $_FILES['file'];
        $uploadDir = 'uploads/';
        if(!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $targetFile = $uploadDir . basename($file['name']);
        if(move_uploaded_file($file['tmp_name'], $targetFile)){
            // Save in DB
            $stmt = $conn->prepare("INSERT INTO templates (template_name, file_name) VALUES (?, ?)");
            $stmt->bind_param("ss", $file['name'], $file['name']);
            $stmt->execute();

            echo json_encode(['success'=>true, 'name'=>$file['name']]);
        } else {
            echo json_encode(['success'=>false,'message'=>'File upload failed']);
        }
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Document Template</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    /* FONTS */
    @import url('https://fonts.googleapis.com/css2?family=UnifrakturMaguntia&display=swap'); /* Old English Style fallback */

    .old-english {
        font-family: "UnifrakturMaguntia", "Old English Text MT", serif;
    }

    #certificate-editor {
        font-family: 'Times New Roman', Times, serif;
    }

    /* WORD STYLE PAPER */
    .paper {
        width: 8.5in;
        min-height: 11in;
        padding: 0.8in 1in;
        margin: 20px auto;
        background: white;
        box-shadow: 0 0 15px rgba(0,0,0,0.3);
        position: relative;
        color: black;
        outline: none;
    }

    /* EDITABLE INPUTS AS LINES */
    .editable-line {
        border: none;
        border-bottom: 1px solid black;
        background: transparent;
        outline: none;
        text-align: center;
        display: inline-block;
        font-family: inherit;
    }

    /* TOOLBAR STYLE */
    .word-toolbar button {
        padding: 5px 10px;
        border-radius: 4px;
        transition: all 0.2s;
        color: #444;
    }
    .word-toolbar button:hover {
        background-color: #e2e8f0;
    }

    @media print {
        .no-print { display: none !important; }
        body { background: white !important; margin: 0; padding: 0; }
        .paper { 
            box-shadow: none !important; 
            margin: 0 !important; 
            width: 100% !important; 
            padding: 0.5in !important; 
        }
        .editable-line { 
            border-bottom: 1px solid black !important; 
            -webkit-print-color-adjust: exact; 
        }
    }
</style>
</head>
<body class="bg-gray-200">

<div id="main-ui" class="flex h-screen">
    <!-- Sidebar -->
    <div class="w-64 bg-white shadow-lg flex flex-col justify-between">
        <div>
            <div class="p-6 border-b">
                <h2 class="text-xl font-bold text-blue-900">Project Manager</h2>
            </div>
            <nav class="p-4 space-y-2">
                <a href="dashboard.php" class="flex items-center p-2 hover:bg-gray-100 rounded-lg"><i class="fas fa-chart-line mr-2"></i> Overview</a>
                <a href="projects.php" class="flex items-center p-2 hover:bg-gray-100 rounded-lg"><i class="fas fa-folder mr-2"></i> Projects</a>
                <a href="document_template.php" class="flex items-center p-2 bg-blue-100 rounded-lg text-blue-900 font-semibold"><i class="fas fa-file mr-2"></i> Templates</a>
            </nav>
        </div>
        <div class="p-4 border-t">
            <a href="logout.php" class="flex items-center text-red-600"><i class="fas fa-sign-out-alt mr-2"></i> Sign Out</a>
        </div>
    </div>

    <!-- Main Dashboard Content -->
    <div class="flex-1 p-8 overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Document Templates</h1>
            <div class="flex space-x-2">
                <button onclick="openAddModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg">
    <i class="fas fa-plus mr-2"></i> Add Template
</button>

<button onclick="openAddFileModal()" class="bg-green-600 text-white px-4 py-2 rounded-lg">
    <i class="fas fa-file-upload mr-2"></i> Add File
</button>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <div id="document-files">
                <div onclick="showEditor()" class="bg-white border border-blue-200 rounded-lg shadow p-4 w-full cursor-pointer hover:bg-blue-50 transition">
                    <div class="flex items-center">
                        <span class="mr-2"><i class="fa-solid fa-file-word fa-lg text-blue-500"></i></span>
                        <span class="font-semibold text-gray-800">Certificate_of_Appearance.docx</span>
                    </div>
                </div>
                <!-- Load from DB -->
                <?php
                $result = $conn->query("SELECT * FROM templates ORDER BY created_at ASC");
                while($row = $result->fetch_assoc()):
                    $iconClass = $row['file_name'] ? 'fa-file' : 'fa-file-word text-blue-500';
                    $fileName = $row['file_name'] ?? $row['template_name'] . '.docx';
                ?>
                <div class="bg-white border border-gray-300 rounded-lg shadow p-4 w-full cursor-pointer hover:bg-gray-50 transition mt-2" onclick="openFileEditor('<?= $fileName ?>')">
                    <div class="flex items-center">
                        <span class="mr-2"><i class="fa-solid <?= $iconClass ?> fa-lg"></i></span>
                        <span class="font-semibold text-gray-800"><?= $fileName ?></span>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>
<!-- ==========================================
     MS WORD STYLE EDITOR SECTION
========================================== -->
<div id="certificate-editor" class="hidden fixed inset-0 z-[100] bg-gray-500 bg-opacity-50 overflow-y-auto">
    
    <!-- MS Word Formatting Ribbon -->
    <div class="no-print bg-white border-b shadow-md sticky top-0 z-[110]">
        <!-- Top bar -->
        <div class="flex justify-between items-center px-6 py-2 border-b">
            <button onclick="hideEditor()" class="text-gray-600 hover:text-red-600"><i class="fas fa-arrow-left"></i> Back to Templates</button>
            <div class="font-bold text-blue-900">PRC Document Editor</div>
            <button onclick="window.print()" class="bg-blue-600 text-white px-5 py-1.5 rounded shadow"><i class="fas fa-print mr-2"></i> Print / Export</button>
        </div>
        
        
        <!-- Formatting Ribbon -->
        <div class="word-toolbar flex items-center space-x-4 px-6 py-2 bg-slate-50 overflow-x-auto">
            <select onchange="formatText('fontName', this.value)" class="border rounded px-2 py-1 text-sm outline-none">
                <option value="Times New Roman">Times New Roman</option>
                <option value="Arial">Arial</option>
                <option value="Georgia">Georgia</option>
                <option value="UnifrakturMaguntia">Old English</option>
            </select>
            <div class="h-6 w-px bg-gray-300"></div>
            <button onclick="formatText('bold')" title="Bold"><i class="fas fa-bold"></i></button>
            <button onclick="formatText('italic')" title="Italic"><i class="fas fa-italic"></i></button>
            <button onclick="formatText('underline')" title="Underline"><i class="fas fa-underline"></i></button>
            <div class="h-6 w-px bg-gray-300"></div>
            <button onclick="formatText('justifyLeft')"><i class="fas fa-align-left"></i></button>
            <button onclick="formatText('justifyCenter')"><i class="fas fa-align-center"></i></button>
            <button onclick="formatText('justifyRight')"><i class="fas fa-align-right"></i></button>
        </div>
    </div>


<script>
/* ===============================
   Show / Hide Editor Functions
================================ */
function showEditor() {
    document.getElementById('certificate-editor').classList.remove('hidden');
}

function hideEditor() {
    document.getElementById('certificate-editor').classList.add('hidden');
}

/* ===============================
   Text Formatting Function
================================ */
function formatText(command, value = null) {
    document.execCommand(command, false, value);
    document.getElementById('editor-content').focus();
}

/* ===============================
   Optional: Default focus on editor
================================ */
document.getElementById('editor-content').addEventListener('focus', () => {
    console.log('Editor active');
});
</script>

    <!-- The Paper Interface -->
    <div class="paper" contenteditable="false">
        
        <!-- Header Section -->
        <div class="flex justify-between items-start">
            <div class="w-20"><img src="PRC logo.png"></div>
            <div class="text-center">
                <p class="old-english text-[14pt] leading-none mb-1">Republic of the Philippines</p>
                <h1 class="old-english text-[16pt] leading-none mb-1">Professional Regulation Commission</h1>
                <p class="old-english text-[14pt] leading-none mb-1">Regional Office I</p>
            </div>
            <div class="w-24"><img src="Bagong_Pilipinas_logo.png"></div>
        </div>

        <h1 class="text-center text-[20pt] font-bold tracking-[0.3em] my-16">CERTIFICATE OF APPEARANCE</h1>

        <p class="font-bold text-[12pt] mb-8" contenteditable="true">TO WHOM IT MAY CONCERN:</p>

        <!-- Main Body - contenteditable="true" makes the whole block like Word -->
        <div class="text-[13pt] leading-[2.8] text-justify" contenteditable="true">
            This is to certify that <input type="text" class="editable-line w-64 italic" placeholder="(name of client)">, 
            <input type="text" class="editable-line w-44 italic" placeholder="(position)"> of 
            <input type="text" class="editable-line w-72 italic" placeholder="(office / agency)">, 
            personally appeared at the PRC Regional Office I, Rosales, Pangasinan, on 
            <input type="text" class="editable-line w-56 italic" placeholder="(date)"> to 
            <input type="text" class="editable-line w-full italic mt-2" placeholder="(purpose)">.
        </div>

        <p class="mt-10 text-[13pt]" contenteditable="true">
            This certification is issued upon the request of the above-mentioned individual for whatever legal purpose it may serve.
        </p>

        <div class="mt-16 text-[13pt]" contenteditable="false">
    Rosales, Pangasinan, Philippines<br>
    <!-- Date picker (for selection only) -->
<input type="date" id="cert-full-date" class="w-60 p-1 border rounded no-print">

<!-- Day / Month / Year (readonly, for printing) -->
<div class="mt-2">
    <input type="text" id="cert-day" class="editable-line w-16 text-center" readonly> day of 
    <input type="text" id="cert-month" class="editable-line w-44 text-center" readonly>, 
    <input type="text" id="cert-year" class="editable-line w-20 text-center" readonly>
</div>

<style>
/* Hide elements with .no-print when printing */
@media print {
    .no-print {
        display: none;
    }
}
</style>

<script>
const fullDateInput = document.getElementById('cert-full-date');
const dayInput = document.getElementById('cert-day');
const monthInput = document.getElementById('cert-month');
const yearInput = document.getElementById('cert-year');

fullDateInput.addEventListener('change', () => {
    const selectedDate = new Date(fullDateInput.value);
    if (!isNaN(selectedDate)) {
        const options = { month: 'long' }; // e.g., "February"
        dayInput.value = selectedDate.getDate();
        monthInput.value = selectedDate.toLocaleDateString('en-US', options);
        yearInput.value = selectedDate.getFullYear();
    } else {
        dayInput.value = '';
        monthInput.value = '';
        yearInput.value = '';
    }
});
</script>

        
      <!-- Add this CSS to your <style> block -->
<style>
    .signatory-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        background: white;
        border: 1px solid #ccc;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        z-index: 50;
        display: none;
    }
    .signatory-item:hover { background-color: #3b82f6; color: white; }
    .signatory-item { padding: 8px 12px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; }
    /* Hide signature pad border, clear button, and label on print */
    @media print {
        .signature-pad-container {
            border: none !important;
            box-shadow: none !important;
        }
        .signature-pad, .print-signature-canvas {
            border: none !important;
            box-shadow: none !important;
        }
        .no-print {
            display: none !important;
        }
    }
</style>

<!-- ==========================================
     SIGNATORY MANAGER UI (Add this to your Toolbar)
     ========================================== -->
<div class="flex flex-col items-end ml-auto mb-20">
    <div class="relative w-64">
        <label class="font-bold text-gray-700 text-[10px] uppercase block mb-1">Select Signatory:</label>
        
        <!-- The Select Box -->
        <div onclick="toggleSignatoryList()" class="flex justify-between items-center px-3 py-1.5 border rounded-lg text-sm bg-gray-50 cursor-pointer font-bold uppercase">
            <span id="current-selected-name">Select Name</span>
            <i class="fas fa-chevron-down text-[10px]"></i>
        </div>

        <!-- The Dropdown List -->
        <div id="signatory-list" class="signatory-dropdown rounded-b-lg overflow-hidden">
            <!-- List items will be injected here by JS -->
            <div id="list-container"></div>
            
            <!-- Add New Section -->
            <div class="p-2 border-t bg-gray-50">
                <div class="flex gap-1">
                    <input type="text" id="new-sig-name" placeholder="Add name..." class="w-full text-xs p-1 border rounded outline-none">
                    <button onclick="addNewSignatory()" class="bg-green-600 text-white px-2 rounded text-xs"><i class="fas fa-plus"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================
     DOCUMENT SIGNATORY BLOCK
     ========================================== -->
<!-- Replace your current signatory name input with this -->
<div class="mt-28 flex justify-end">
    <div class="text-center w-96">
        <!-- Signature Pad -->
        <div class="flex flex-col items-center signature-pad-container" style="margin-bottom: 10px;">
            <canvas class="signature-pad border border-gray-400 rounded print-signature-canvas" width="320" height="80" style="background:white;"></canvas>
            <button type="button" class="clear-signature text-xs text-blue-600 mt-1 no-print">Clear Signature</button>
            <div class="text-[10px] text-gray-500 no-print">Sign above</div>
        </div>
        <input type="text" id="doc-signatory-name" class="editable-line w-full font-bold uppercase text-center" placeholder="(NAME OF SIGNATORY)">
        <div class="border-b border-black w-full"></div>
        <input type="text" id="doc-signatory-position" class="editable-line w-full font-bold lowercase text-center mt-2" placeholder="(position)">
        <div class="border-b border-black w-full"></div>
        <input type="text" id="doc-signatory-office" class="editable-line w-full font-bold lowercase text-center mt-2" placeholder="(office/divisiom)">
        <div class="border-b border-black w-full"></div>
    </div>
</div>
<script src="signature_pad.js"></script>

<script>
// Initial list of signatories
let signatories = JSON.parse(localStorage.getItem('saved_signatories')) || [
    "JUAN DELA CRUZ",
    "MARIA SANTOS",
    "PEDRO REYES",
    "ANA LOPEZ"
];

function renderSignatoryList() {
    const container = document.getElementById('list-container');
    container.innerHTML = '';

    signatories.forEach((name, index) => {
        const div = document.createElement('div');
        div.className = 'signatory-item border-b text-xs font-bold uppercase group';
        div.innerHTML = `
            <span onclick="selectSignatory('${name}')" class="flex-1">${name}</span>
            <button onclick="deleteSignatory(event, ${index})" class="text-gray-400 hover:text-red-500 opacity-0 group-hover:opacity-100 transition">
                <i class="fas fa-trash-alt"></i>
            </button>
        `;
        container.appendChild(div);
    });
}

function toggleSignatoryList() {
    const list = document.getElementById('signatory-list');
    list.style.display = list.style.display === 'block' ? 'none' : 'block';
}

function selectSignatory(name) {
    document.getElementById('current-selected-name').innerText = name;
    document.getElementById('doc-signatory-name').value = name;
    toggleSignatoryList();
}

function addNewSignatory() {
    const input = document.getElementById('new-sig-name');
    const name = input.value.trim().toUpperCase();
    
    if (name) {
        signatories.push(name);
        saveAndRefresh();
        input.value = '';
    }
}

function deleteSignatory(event, index) {
    event.stopPropagation(); // Prevent choosing the name while deleting
    if(confirm("Delete this signatory?")) {
        signatories.splice(index, 1);
        saveAndRefresh();
    }
}

function saveAndRefresh() {
    localStorage.setItem('saved_signatories', JSON.stringify(signatories));
    renderSignatoryList();
}

// Close dropdown if clicked outside
window.addEventListener('click', function(e) {
    if (!document.getElementById('signatory-list').contains(e.target) && 
        !e.target.closest('[onclick="toggleSignatoryList()"]')) {
        document.getElementById('signatory-list').style.display = 'none';
    }
});

// Load the list on startup
document.addEventListener('DOMContentLoaded', renderSignatoryList);
</script>
        <!-- Document Metadata -->
        <div class="mt-28 text-[10px] text-gray-400 italic font-serif">
            <p>RO-REG1/REGU/regu</p>
            <p class="mt-4 font-bold text-black">Note: Not valid without dry seal and if there is any alteration.</p>
        </div>

        <div class="absolute bottom-10 right-10 text-[9px] uppercase text-right text-gray-400">
            <p>HRMD-PD-01</p>
            <p>Rev. 01</p>
            <p>July 17, 2017</p>
            <p>Page 1 of 1</p>
        </div>
    </div>
</div>

<!-- Modal Logic remains identical to your original code -->
<div id="add-modal" class="fixed inset-0 bg-black bg-opacity-40 hidden z-50 flex justify-center items-center">
    <div class="bg-white rounded-lg p-6 w-full max-w-lg relative">
        <button onclick="closeAddModal()" class="absolute top-2 right-2 text-gray-400 hover:text-red-500 text-2xl">&times;</button>
        <h2 class="text-lg font-bold mb-4">Add New Template</h2>
        <input type="text" id="templateName" placeholder="Template Name" class="w-full border px-4 py-2 rounded mb-3">
        <button onclick="saveTemplate()" class="w-full bg-blue-600 text-white py-2 rounded">Save</button>
    </div>
</div>

<script>
function showEditor() {
    document.getElementById('certificate-editor').classList.remove('hidden');
    document.getElementById('main-ui').classList.add('hidden');
}
function hideEditor() {
    document.getElementById('certificate-editor').classList.add('hidden');
    document.getElementById('main-ui').classList.remove('hidden');
}

// Your existing Database functions
function openAddModal(){ document.getElementById("add-modal").classList.remove("hidden"); }
function closeAddModal(){ document.getElementById("add-modal").classList.add("hidden"); }
function openAddFileModal(){ /* implementation */ }

function saveTemplate() {
    const templateName = document.getElementById('templateName').value.trim();
    if(!templateName) return;
    const formData = new FormData();
    formData.append('template_name', templateName);
    fetch('document_template.php',{ method:'POST', body: formData })
        .then(res=>res.json())
        .then(data=>{ if(data.success) location.reload(); });
}
</script>

</body>
</html>