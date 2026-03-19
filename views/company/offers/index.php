<!-- views/company/offers/index.php -->
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-envelope-open me-2"></i>Offer Letters</span></div>
            <div class="table-responsive">
                <table class="table table-hover datatable mb-0">
                    <thead><tr><th>Student</th><th>Email</th><th>Package</th><th>Joining Date</th><th>Response</th><th>Uploaded</th><th>Download</th></tr></thead>
                    <tbody>
                    <?php foreach (($offers ?? []) as $offer):
                        $rc = ['Pending'=>'warning','Accepted'=>'success','Declined'=>'danger'][$offer['student_response']] ?? 'secondary';
                    ?>
                        <tr>
                            <td><strong class="small"><?= htmlspecialchars($offer['student_name']) ?></strong></td>
                            <td><small class="text-muted"><?= htmlspecialchars($offer['student_email']) ?></small></td>
                            <td class="fw-bold text-success">₹<?= number_format((float)($offer['package']??0)/100000,1) ?>L</td>
                            <td><small><?= !empty($offer['joining_date']) ? date('d M Y', strtotime($offer['joining_date'])) : '-' ?></small></td>
                            <td><span class="badge bg-<?= $rc ?>"><?= $offer['student_response'] ?></span></td>
                            <td><small class="text-muted"><?= date('d M Y', strtotime($offer['uploaded_at'])) ?></small></td>
                            <td>
                                <a href="/placement/<?= htmlspecialchars($offer['offer_letter_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-download me-1"></i>PDF
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($offers)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-5">
                            <i class="bi bi-envelope-open display-6 d-block mb-2 opacity-25"></i>
                            No offer letters uploaded yet.
                        </td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>