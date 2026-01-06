// ==========================
// GLOBAL JAVASCRIPT
// ==========================

document.addEventListener("DOMContentLoaded", () => {
    console.log("Library Management System Loaded");

    // Button ripple effect (optional)
    const buttons = document.querySelectorAll(".btn");

    buttons.forEach(btn => {
        btn.addEventListener("click", () => {
            btn.style.transform = "scale(0.97)";
            setTimeout(() => {
                btn.style.transform = "scale(1)";
            }, 150);
        });
    });
});

// Confirmation helper
function confirmAction(message) {
    return confirm(message || "Are you sure?");
}
