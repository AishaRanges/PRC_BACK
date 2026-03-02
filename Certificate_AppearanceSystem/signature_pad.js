// signature_pad.js
// Simple signature pad using HTML5 Canvas
window.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.signature-pad').forEach(function(canvas) {
        let drawing = false;
        let ctx = canvas.getContext('2d');
        canvas.addEventListener('mousedown', function(e) {
            drawing = true;
            ctx.beginPath();
            ctx.moveTo(e.offsetX, e.offsetY);
        });
        canvas.addEventListener('mousemove', function(e) {
            if (drawing) {
                ctx.lineTo(e.offsetX, e.offsetY);
                ctx.stroke();
            }
        });
        canvas.addEventListener('mouseup', function() {
            drawing = false;
        });
        canvas.addEventListener('mouseleave', function() {
            drawing = false;
        });
        // Clear button
        let clearBtn = canvas.parentElement.querySelector('.clear-signature');
        if (clearBtn) {
            clearBtn.addEventListener('click', function() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
            });
        }
    });
});
