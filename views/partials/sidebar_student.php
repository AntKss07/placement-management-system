<?php
$currentUrl = $_SERVER['REQUEST_URI'] ?? '';
$isActive = fn($path) => str_contains($currentUrl, $path) ? 'active' : '';
?>
<div class="sidebar-section mb-2">
    <small class="sidebar-section-title">OVERVIEW</small>
</div>
<ul class="sidebar-nav">
    <li class="nav-item">
        <a href="/placement/student/dashboard" class="nav-link <?= $isActive('/student/dashboard') ?>">
            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/student/profile" class="nav-link <?= $isActive('/student/profile') ?>">
            <i class="bi bi-person-circle"></i><span>My Profile</span>
        </a>
    </li>
</ul>

<div class="sidebar-section">
    <small class="sidebar-section-title">PLACEMENT</small>
</div>
<ul class="sidebar-nav">
    <li class="nav-item">
        <a href="/placement/student/companies" class="nav-link <?= $isActive('/student/companies') ?>">
            <i class="bi bi-building"></i><span>Companies</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/student/jobs" class="nav-link <?= $isActive('/student/jobs') ?>">
            <i class="bi bi-briefcase"></i><span>Browse Jobs</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/student/applications" class="nav-link <?= $isActive('/student/applications') ?>">
            <i class="bi bi-file-earmark-text"></i><span>My Applications</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/student/interviews" class="nav-link <?= $isActive('/student/interviews') ?>">
            <i class="bi bi-camera-video"></i><span>Interviews</span>
        </a>
    </li>
</ul>

<div class="sidebar-section">
    <small class="sidebar-section-title">SKILLS & GROWTH</small>
</div>
<ul class="sidebar-nav">
    <li class="nav-item">
        <a href="/placement/student/resume_builder" class="nav-link <?= $isActive('resume_builder') ?>">
            <i class="bi bi-file-earmark-richtext"></i><span>Resume Builder</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/student/resume_analyser" class="nav-link <?= $isActive('resume_analyser') ?>">
            <i class="bi bi-search-heart"></i><span>Resume Analyser</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/student/assessments" class="nav-link <?= $isActive('/student/assessments') ?>">
            <i class="bi bi-clipboard2-check"></i><span>Skill Tests</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/student/interview_prep" class="nav-link <?= $isActive('interview_prep') ?>">
            <i class="bi bi-chat-quote"></i><span>Interview Prep</span>
        </a>
    </li>
</ul>

<div class="sidebar-section">
    <small class="sidebar-section-title">MORE</small>
</div>
<ul class="sidebar-nav">
    <li class="nav-item">
        <a href="/placement/student/documents" class="nav-link <?= $isActive('/student/documents') ?>">
            <i class="bi bi-folder2-open"></i><span>Documents</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/student/chat" class="nav-link <?= $isActive('/student/chat') ?>">
            <i class="bi bi-chat-dots"></i><span>Messages</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="/placement/student/notifications" class="nav-link <?= $isActive('/student/notifications') ?>">
            <i class="bi bi-bell"></i><span>Notifications</span>
        </a>
    </li>
</ul>
