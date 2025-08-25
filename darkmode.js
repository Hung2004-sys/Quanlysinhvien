document.addEventListener("DOMContentLoaded", function () {
    const toggle = document.getElementById("toggleDark");

    if (!toggle) return;

    // Khi load trang, kiểm tra localStorage
    if (localStorage.getItem("dark-mode") === "enabled") {
        document.body.classList.add("dark-mode");
        toggle.textContent = "☀️ Light Mode";
    }

    // Xử lý khi bấm nút
    toggle.addEventListener("click", () => {
        document.body.classList.toggle("dark-mode");
        if (document.body.classList.contains("dark-mode")) {
            toggle.textContent = "☀️ Light Mode";
            localStorage.setItem("dark-mode", "enabled");
        } else {
            toggle.textContent = "🌙 Dark Mode";
            localStorage.setItem("dark-mode", "disabled");
        }
    });
});
