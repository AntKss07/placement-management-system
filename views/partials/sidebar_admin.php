<?php
// Admin Sidebar Navigation
$currentUrl = $_SERVER['REQUEST_URI'] ?? '';
$isActive = fn($path) => str_contains($currentUrl, $path) ? 'active' : '';
?>
<div class="sidebar-section mb-2">
    <small class="sidebar-section-title">MAIN</small>
</div>
<ul class="sidebar-nav">
    <li class="nav-item">
        <a href="/placement/admin/dashboard" class="nav-link <?= $isActive('/admin/dashboard') ?>">
            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>
    </li>
</ul>

<div class="sidebar-section">
    <small class="sidebar-section-title">MANAGE</small>
</div>
<ul class="sidebar-nav">
    <li class="nav-item">
        <a href="/placement/admin/companies" class="nav-link <?= $isActive('/admin/companies') ?>">
            <i class="bi bi-building"></i><span>Companies</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/admin/students" class="nav-link <?= $isActive('/admin/students') ?>">
            <i class="bi bi-people"></i><span>Students</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/admin/jobs" class="nav-link <?= $isActive('/admin/jobs') ?>">
            <i class="bi bi-briefcase"></i><span>Job Postings</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/admin/applications" class="nav-link <?= $isActive('/admin/applications') ?>">
            <i class="bi bi-file-earmark-text"></i><span>Applications</span>
        </a>
    </li>
</ul>

<div class="sidebar-section">
    <small class="sidebar-section-title">REPORTS</small>
</div>
<ul class="sidebar-nav">
    <li class="nav-item">
        <a href="/placement/admin/reports" class="nav-link <?= $isActive('/admin/reports') ?>">
            <i class="bi bi-bar-chart-line"></i><span>Reports</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/admin/announcements" class="nav-link <?= $isActive('/admin/announcements') ?>">
            <i class="bi bi-megaphone"></i><span>Announcements</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/admin/audit_logs" class="nav-link <?= $isActive('/admin/audit') ?>">
            <i class="bi bi-journal-text"></i><span>Audit Logs</span>
        </a>
    </li>
</ul>

<div class="sidebar-section">
    <small class="sidebar-section-title">SYSTEM</small>
</div>
<ul class="sidebar-nav">
    <li class="nav-item">
        <a href="/placement/admin/settings" class="nav-link <?= $isActive('/admin/settings') ?>">
            <i class="bi bi-gear"></i><span>Settings</span>
        </a>
    </li>
</ul>
