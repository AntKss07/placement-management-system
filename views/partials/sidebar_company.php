<?php
$currentUrl = $_SERVER['REQUEST_URI'] ?? '';
$isActive = fn($path) => str_contains($currentUrl, $path) ? 'active' : '';
?>
<div class="sidebar-section mb-2">
    <small class="sidebar-section-title">OVERVIEW</small>
</div>
<ul class="sidebar-nav">
    <li class="nav-item">
        <a href="/placement/company/dashboard" class="nav-link <?= $isActive('/company/dashboard') ?>">
            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>
    </li>
</ul>

<div class="sidebar-section">
    <small class="sidebar-section-title">RECRUITMENT</small>
</div>
<ul class="sidebar-nav">
    <li class="nav-item">
        <a href="/placement/company/jobs" class="nav-link <?= $isActive('/company/jobs') ?>">
            <i class="bi bi-briefcase"></i><span>Job Postings</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/company/applications" class="nav-link <?= $isActive('/company/applications') ?>">
            <i class="bi bi-file-earmark-person"></i><span>Applications</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/company/interviews" class="nav-link <?= $isActive('/company/interviews') ?>">
            <i class="bi bi-camera-video"></i><span>Interviews</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/company/offers" class="nav-link <?= $isActive('/company/offers') ?>">
            <i class="bi bi-envelope-paper"></i><span>Offer Letters</span>
        </a>
    </li>
</ul>

<div class="sidebar-section">
    <small class="sidebar-section-title">INSIGHTS</small>
</div>
<ul class="sidebar-nav">
    <li class="nav-item">
        <a href="/placement/company/analytics" class="nav-link <?= $isActive('/company/analytics') ?>">
            <i class="bi bi-graph-up-arrow"></i><span>Analytics</span>
        </a>
    </li>
</ul>
