<!-- views/student/companies/index.php -->
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card p-3 mb-3">
            <input type="text" id="compSearch" class="form-control" placeholder="🔍  Search companies..." onkeyup="filterCompanies(this.value)">
        </div>
        <div class="row g-3" id="compGrid">
        <?php foreach (($companies ?? []) as $c): ?>
            <div class="col-md-4 comp-card" data-name="<?= strtolower(htmlspecialchars($c['name'])) ?>" data-industry="<?= strtolower($c['industry']??'') ?>">
                <div class="chart-card h-100" style="transition:.2s" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div class="p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <?php if (!empty($c['logo'])): ?>
                                <img src="/placement/<?= htmlspecialchars($c['logo']) ?>" height="44" class="rounded" alt="">
                            <?php else: ?>
                                <div class="rounded d-flex align-items-center justify-content-center" style="width:44px;height:44px;background:var(--primary);font-size:1.2rem;font-weight:700">
                                    <?= strtoupper(substr($c['name'],0,1)) ?>
                                </div>
                            <?php endif; ?>
                            <div>
                                <h6 class="fw-bold mb-0"><?= htmlspecialchars($c['name']) ?></h6>
                                <small class="text-muted"><?= htmlspecialchars($c['industry']??'') ?></small>
                            </div>
                        </div>
                        <p class="text-muted small mb-3" style="line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">
                            <?= htmlspecialchars($c['description']??'') ?>
                        </p>
                        <div class="d-flex gap-2 flex-wrap">
                            <?php if ($c['city']): ?><span class="badge bg-dark"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($c['city']) ?></span><?php endif; ?>
                            <?php if ($c['employee_count']): ?><span class="badge bg-dark"><i class="bi bi-people me-1"></i><?= htmlspecialchars($c['employee_count']) ?></span><?php endif; ?>
                            <?php if ($c['founded_year']): ?><span class="badge bg-dark">Est.<?= $c['founded_year'] ?></span><?php endif; ?>
                        </div>
                    </div>
                    <div class="border-top p-3 d-flex justify-content-between" style="border-color:rgba(255,255,255,0.07)!important">
                        <span class="badge bg-<?= ($c['open_jobs']??0)>0?'success':'secondary' ?>"><?= $c['open_jobs']??0 ?> open <?= ($c['open_jobs']??0)===1?'job':'jobs' ?></span>
                        <a href="/placement/student/companies/view/<?= $c['company_id'] ?>" class="btn btn-sm btn-outline-primary">View</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($companies)): ?>
            <div class="col-12 text-center py-5 text-muted"><i class="bi bi-building display-6 d-block mb-2 opacity-25"></i>No companies registered yet.</div>
        <?php endif; ?>
        </div>
    </div>
</div>
<script>
function filterCompanies(q) {
    document.querySelectorAll('.comp-card').forEach(c => {
        const match = c.dataset.name.includes(q.toLowerCase()) || c.dataset.industry.includes(q.toLowerCase());
        c.style.display = match ? '' : 'none';
    });
}
</script>