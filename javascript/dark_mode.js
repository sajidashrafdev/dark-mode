document.addEventListener("DOMContentLoaded", function () {
    const btn = document.getElementById("dark-mode-btn");
    if (btn) {
        btn.addEventListener("click", function () {
            document.body.classList.toggle("dark-mode-enabled");
        });
    }
});
