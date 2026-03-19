<!-- views/expert/dashboard.php -->
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="row g-3">
            <div class="col-6 col-md-4">
                <div class="kpi-card" style="--kpi-color:#2563EB"><div class="kpi-icon"><i class="bi bi-camera-video-fill"></i></div>
                <div class="kpi-value"><?= $stats['lectures']??0 ?></div><div class="kpi-label">Lectures</div></div>
            </div>
            <div class="col-6 col-md-4">
                <div class="kpi-card" style="--kpi-color:#10B981"><div class="kpi-icon"><i class="bi bi-clipboard-check-fill"></i></div>
                <div class="kpi-value"><?= $stats['reviews_done']??0 ?></div><div class="kpi-label">Project Reviews</div></div>
            </div>
            <div class="col-6 col-md-4">
                <div class="kpi-card" style="--kpi-color:#F59E0B"><div class="kpi-icon"><i class="bi bi-people-fill"></i></div>
                <div class="kpi-value"><?= $stats['students_reached']??0 ?></div><div class="kpi-label">Students Reached</div></div>
            </div>
        </div>
    </div>

    <div class="col-12" data-aos="fade-up">
        <div class="chart-card p-4">
            <h6 class="fw-bold mb-2">Welcome, Expert!</h6>
            <p class="text-muted small">Your role as an Industry Expert helps students bridge the gap between academia and industry.</p>
            <div class="d-flex gap-2">
                <a href="/placement/expert/lectures" class="btn btn-primary"><i class="bi bi-camera-video me-2"></i>Schedule Lecture</a>
                <a href="/placement/expert/reviews" class="btn btn-outline-secondary"><i class="bi bi-clipboard-check me-2"></i>Review Projects</a>
            </div>
        </div>
    </div>
</div>