<?php
// certificate_form.php
// Form for generating Certificate of Appearance
?>
<!DOCTYPE html>
<html>
<head>
    <title>Generate Certificate of Appearance</title>
    <style>
        label { display: block; margin-top: 10px; }
        .signature-pad { border: 1px solid #ccc; width: 300px; height: 100px; }
    </style>
</head>
<body>
    <h2>Certificate of Appearance Generator</h2>
    <form action="save_certificate.php" method="POST" enctype="multipart/form-data">
        <label>Certificate Number: <input type="text" name="certificate_number" required></label>
        <label>Date: <input type="date" name="issued_date" required></label>
        <label>Location: <input type="text" name="location" required></label>
        <label>Remarks: <textarea name="remarks"></textarea></label>
        <hr>
        <h3>Officials</h3>
        <div id="officials">
            <div class="official-block">
                <label>Name: <input type="text" name="officials[0][name]" required></label>
                <label>Designation: <input type="text" name="officials[0][designation]" required></label>
                <label>Signature:
                    <br>
                    <canvas class="signature-pad" width="300" height="100"></canvas>
                    <button type="button" class="clear-signature">Clear</button>
                    <input type="hidden" name="officials[0][signature_data]">
                </label>
            </div>
        </div>
        <button type="button" onclick="addOfficial()">Add Another Official</button>
        <br><br>
        <button type="submit">Generate Certificate</button>
    </form>
    <script src="signature_pad.js"></script>
    <script>
        let officialCount = 1;
        function addOfficial() {
            const officialsDiv = document.getElementById('officials');
            const block = document.createElement('div');
            block.className = 'official-block';
            block.innerHTML = `
                <label>Name: <input type="text" name="officials[${officialCount}][name]" required></label>
                <label>Designation: <input type="text" name="officials[${officialCount}][designation]" required></label>
                <label>Signature:<br>
                    <canvas class=\"signature-pad\" width=\"300\" height=\"100\"></canvas>
                    <button type=\"button\" class=\"clear-signature\">Clear</button>
                    <input type=\"hidden\" name=\"officials[${officialCount}][signature_data]\">
                </label>
            `;
            officialsDiv.appendChild(block);
            officialCount++;
        }
        // On submit, save all signature pads as data URLs
        document.querySelector('form').addEventListener('submit', function(e) {
            document.querySelectorAll('.official-block').forEach(function(block, idx) {
                const canvas = block.querySelector('.signature-pad');
                if (canvas) {
                    const dataUrl = canvas.toDataURL();
                    block.querySelector('input[type="hidden"]').value = dataUrl;
                }
            });
        });
    </script>
</body>
</html>
