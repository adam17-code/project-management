<?php
require_once __DIR__ . "/../config/auth.php";
?>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <img src="http://localhost/project-management/uploads/icon/Logo.png" style="cursor: pointer;" onclick="window.location = '/project-management/modules/dashboard'">

        <button class="menu-close" onclick="toggleSidebar()">❌</button>
    </div>
    <ul class="sidebar-menu">
        <li><a href="/project-management/modules/dashboard">Dashboard</a></li>
        <li><a href="/project-management/modules/projects">Projects</a></li>

        <!-- Dropdown My Work -->
        <li class="dropdown">
            <a href="#" class="dropdown-toggle" onclick="toggleDropdown('myWorkMenu')">My Work ▼</a>
            <ul class="dropdown-menu" id="myWorkMenu">
                <li><a href="/project-management/modules/mywork/tasks">Tasks</a></li>
                <li><a href="#">Activity</a></li>
            </ul>
        </li>

        <li><a href="/project-management/modules/users">Users</a></li>
        <li><a href="/project-management/modules/invoices">Invoices</a></li>

        <!-- Dropdown Reports -->
        <li><a href="/project-management/modules/history">History</a></li>

        <!-- Dropdown Settings -->
        <li class="dropdown">
            <a href="#" class="dropdown-toggle" onclick="toggleDropdown('settingsMenu')">Settings ▼</a>
            <ul class="dropdown-menu" id="settingsMenu">
                <li><a href="/project-management/modules/departements">Project Department</a></li>
                <li><a href="/project-management/modules/roles">Roles</a></li>
                <li><a href="/project-management/modules/labels">Labels</a></li>
            </ul>
        </li>
    </ul>
    <div class="sidebar-footer">
        <a href="/project-management/modules/logout.php">Logout</a>
    </div>
</aside>

<!-- Tombol ☰ hanya muncul di mobile -->
<button class="menu-toggle" onclick="toggleSidebar()">☰</button>

