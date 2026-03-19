<?php
$currentUrl = $_SERVER['REQUEST_URI'] ?? '';
$isActive = fn($path) => str_contains($currentUrl, $path) ? 'active' : '';
?>
<ul class="sidebar-nav mt-2">
    <li class="nav-item">
        <a href="/placement/officer/dashboard" class="nav-link <?= $isActive('/officer/dashboard') ?>">
            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/officer/students" class="nav-link <?= $isActive('/officer/students') ?>">
            <i class="bi bi-people"></i><span>Students</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/officer/drives" class="nav-link <?= $isActive('/officer/drives') ?>">
            <i class="bi bi-calendar-event"></i><span>Placement Drives</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/officer/announcements" class="nav-link <?= $isActive('/officer/announcements') ?>">
            <i class="bi bi-megaphone"></i><span>Announcements</span>
        </a>
    </li>
</ul>
