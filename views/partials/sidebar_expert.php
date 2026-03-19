<?php
$currentUrl = $_SERVER['REQUEST_URI'] ?? '';
$isActive = fn($path) => str_contains($currentUrl, $path) ? 'active' : '';
?>
<ul class="sidebar-nav mt-2">
    <li class="nav-item">
        <a href="/placement/expert/dashboard" class="nav-link <?= $isActive('/expert/dashboard') ?>">
            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/expert/lectures" class="nav-link <?= $isActive('/expert/lectures') ?>">
            <i class="bi bi-camera"></i><span>Lectures</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/expert/reviews" class="nav-link <?= $isActive('/expert/reviews') ?>">
            <i class="bi bi-star-half"></i><span>Project Reviews</span>
        </a>
    </li>
</ul>
