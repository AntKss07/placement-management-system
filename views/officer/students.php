<?php
// views/officer/students.php
?>
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card p-3 mb-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-3"><input type="text" name="q" class="form-control" placeholder="Search students..." value="<?= htmlspecialchars($_GET['q']??'') ?>"></div>
                <div class="col-md-3"><select name="dept" class="form-select">
                    <option value="">All Depts</option>
                    <?php foreach (['CSE','IT','ECE','EEE','MECH','CIVIL','AIDS','AIML'] as $d): ?><option <?=($_GET['dept']??'')===$d?'selected':''?>><?=$d?></option><?php endforeach; ?>
                </select></div>
                <div class="col-md-3"><select name="status" class="form-select">
                    <option value="">All Status</option>
                    <?php foreach (['active','placed','inactive'] as $s): ?><option <?=($_GET['status']??'')===$s?'selected':''?>><?=$s?></option><?php endforeach; ?>
                </select></div>
                <div class="col-md-3"><button class="btn btn-primary w-100">Filter</button></div>
            </form>
        </div>
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-people me-2"></i>Students (<?= count($students??[]) ?>)</span></div>
            <div class="table-responsive"><table class="table table-hover datatable mb-0">
                <thead><tr><th>Name</th><th>Roll No</th><th>Dept</th><th>CGPA</th><th>Arrears</th><th>Status</th><th>Applications</th></tr></thead>
                <tbody>
                <?php foreach ($students??[] as $s):
                    $sc=['active'=>'success','placed'=>'primary','inactive'=>'secondary'][$s['status']??'active']??'secondary';
                ?>
                <tr>
                    <td class="small fw-semibold"><?= htmlspecialchars($s['name']) ?></td>
                    <td class="small text-muted"><?= htmlspecialchars($s['roll_no']) ?></td>
                    <td><span class="badge bg-dark"><?=$s['department']?></span></td>
                    <td class="fw-bold small <?= $s['cgpa']>=8?'text-success':($s['cgpa']>=6.5?'text-warning':'text-danger') ?>"><?= number_format($s['cgpa'],2) ?></td>
                    <td class="text-center"><?php if ($s['current_arrears']>0): ?><span class="badge bg-danger"><?=$s['current_arrears']?></span><?php else: ?>✓<?php endif; ?></td>
                    <td><span class="badge bg-<?=$sc?>"><?= ucfirst($s['status']??'active') ?></span></td>
                    <td class="text-center"><?= $s['app_count']??0 ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table></div>
        </div>
    </div>
</div>