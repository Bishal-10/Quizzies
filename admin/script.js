let sidebar = document.querySelector(".sidebar");
let sidebarBtn = document.querySelector(".sidebarBtn");

sidebarBtn.onclick = function () {
    if (window.innerWidth <= 768) {
        sidebar.classList.toggle("mobile-open");
    } else {
        sidebar.classList.toggle("close");
    }
}

// Auto-close on resize
window.addEventListener('resize', () => {
    if (window.innerWidth > 768) {
        sidebar.classList.remove("mobile-open");
        sidebar.classList.remove("close"); // optional: default to open on desktop
    } else {
        sidebar.classList.remove("mobile-open");
        sidebar.classList.add("close"); // optional: default to icons on mobile
    }
});
