// ===== Confirm Delete =====
document.addEventListener("DOMContentLoaded", function () {

    const deleteButtons = document.querySelectorAll(".btn-delete");

    deleteButtons.forEach(btn => {
        btn.addEventListener("click", function (e) {
            if (!confirm("Are you sure you want to delete this item?")) {
                e.preventDefault();
            }
        });
    });

});

// ===== Auto Close Alert =====
setTimeout(() => {
    const alerts = document.querySelectorAll(".alert");
    alerts.forEach(alert => {
        alert.style.transition = "0.5s";
        alert.style.opacity = "0";
        setTimeout(() => alert.remove(), 500);
    });
}, 3000);

// ===== Simple Form Validation =====
document.addEventListener("submit", function (e) {
    const form = e.target;
    if (!form.checkValidity()) {
        e.preventDefault();
        alert("Please fill all required fields correctly.");
    }
});