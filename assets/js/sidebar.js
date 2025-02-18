// Toggle Sidebar (Mobile)
function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    const menuToggle = document.querySelector(".menu-toggle");

    sidebar.classList.toggle("open");

    // Sembunyikan tombol ☰ saat sidebar terbuka
    if (sidebar.classList.contains("open")) {
        menuToggle.style.display = "none";
    } else {
        menuToggle.style.display = "block";
    }
}

// Toggle Dropdown Menu
function toggleDropdown(menuId) {
    const dropdown = document.getElementById(menuId).parentElement;
    dropdown.classList.toggle("open");
}
