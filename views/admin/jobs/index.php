<!-- views/admin/jobs/index.php -->
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header d-flex justify-content-between">
                <span class="chart-title"><i class="bi bi-briefcase me-2"></i>Job Postings</span>
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" onchange="location='?status='+this.value" style="width:130px">
                        <option value="">All Status</option>
                        <?php foreach (['open','closed','expired','draft'] as $s): ?>
                            <option value="<?=$s?>" <?= ($_GET['status']??'')===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover datatable mb-0">
                    <thead><tr><th>Company</th><th>Job Title</th><th>Type</th><th>Package</th><th>Vacancies</th><th>Deadline</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach (($jobs ?? []) as $j):
                        $daysLeft = (int)ceil((strtotime($j['application_deadline']) - time()) / 86400);
                    ?>
                        <tr>
                            <td><small><?= htmlspecialchars($j['company_name'] ?? '') ?></small></td>
                            <td>
                                <strong class="small"><?= htmlspecialchars($j['job_title']) ?></strong>
                                <?php if ($j['is_featured']): ?><span class="badge bg-warning text-dark ms-1">⭐ Featured</span><?php endif; ?>
                            </td>
                            <td><span class="badge bg-dark"><?= $j['job_type'] ?></span></td>
                            <td class="small fw-bold text-success"><?= htmlspecialchars($j['package_ctc'] ?? '-') ?></td>
                            <td>
                                <?= $j['remaining_vacancies'] ?>/<?= $j['total_vacancies'] ?>
                                <div class="progress mt-1" style="height:3px">
                                    <div class="progress-bar bg-primary" style="width:<?= $j['total_vacancies']>0?round($j['filled_positions']/$j['total_vacancies']*100):0 ?>%"></div>
                                </div>
                            </td>
                            <td>
                                <span class="badge <?= $daysLeft<=3?'bg-danger':($daysLeft<=7?'bg-warning text-dark':'bg-secondary') ?>">
                                    <?= $daysLeft>0?$daysLeft.'d left':'Expired' ?>
                                </span>
                            </td>
                            <td>
                                <?php $sc=['open'=>'success','closed'=>'danger','expired'=>'secondary','draft'=>'warning'][$j['status']]??'secondary'; ?>
                                <span class="badge bg-<?= $sc ?>"><?= ucfirst($j['status']) ?></span>
                            </td>
                            <td>
                                <a href="/placement/admin/jobs/view/<?= $j['job_id'] ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>