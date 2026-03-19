<?php
$currentUrl = $_SERVER['REQUEST_URI'] ?? '';
$isActive = fn($path) => str_contains($currentUrl, $path) ? 'active' : '';
?>
<ul class="sidebar-nav mt-2">
    <li class="nav-item">
        <a href="/placement/mentor/dashboard" class="nav-link <?= $isActive('/mentor/dashboard') ?>">
            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/mentor/connections" class="nav-link <?= $isActive('/mentor/connections') ?>">
            <i class="bi bi-person-lines-fill"></i><span>Connections</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/mentor/sessions" class="nav-link <?= $isActive('/mentor/sessions') ?>">
            <i class="bi bi-calendar-check"></i><span>Sessions</span>
        </a>
    </li>
</ul>
