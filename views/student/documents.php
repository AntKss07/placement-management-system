<?php // views/student/documents.php ?>
<div class="row g-4">
    <div class="col-12" data-aos="fade-up">
        <div class="chart-card mb-4">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-upload me-2"></i>Upload Document</span></div>
            <div class="chart-body p-4">
                <form method="POST" action="/placement/student/documents/upload" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?=$csrf??''?>">
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label small fw-semibold">Document Type</label>
                            <select name="doc_type" class="form-select">
                                <?php foreach (['Resume','10th Marksheet','12th Marksheet','Semester Marksheets','Character Certificate','Aadhar Card','PAN Card','Photo','Offer Letter','Other'] as $dt): ?>
                                    <option><?=$dt?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-5"><label class="form-label small fw-semibold">File (PDF/Image, max 5MB)</label>
                            <input type="file" name="document" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required></div>
                        <div class="col-md-3 d-flex align-items-end"><button class="btn btn-primary w-100"><i class="bi bi-cloud-upload me-2"></i>Upload</button></div>
                    </div>
                </form>
            </div>
        </div>
        <div class="chart-card">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-folder me-2"></i>My Documents (<?= count($documents??[]) ?>)</span></div>
            <div class="table-responsive"><table class="table table-hover mb-0">
                <thead><tr><th>Type</th><th>Filename</th><th>Uploaded</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($documents??[] as $doc):
                    $vc=['verified'=>'success','pending'=>'warning','rejected'=>'danger'][$doc['verification_status']??'pending']??'warning';
                ?><tr>
                    <td class="small fw-semibold"><?= htmlspecialchars($doc['doc_type']??$doc['document_type']??'') ?></td>
                    <td class="small text-muted"><?= htmlspecialchars(basename($doc['file_path']??'')) ?></td>
                    <td><small class="text-muted"><?= date('d M Y', strtotime($doc['uploaded_at']??'now')) ?></small></td>
                    <td><span class="badge bg-<?=$vc?>"><?= ucfirst($doc['verification_status']??'pending') ?></span></td>
                    <td>
                        <a href="/placement/<?= htmlspecialchars($doc['file_path']??'') ?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <form method="POST" action="/placement/student/documents/delete/<?= $doc['document_id'] ?>" class="d-inline">
                            <input type="hidden" name="csrf_token" value="<?=$csrf??''?>">
                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr><?php endforeach; ?>
                <?php if (empty($documents)): ?><tr><td colspan="5" class="text-center text-muted py-5">No documents uploaded yet.</td></tr><?php endif; ?>
                </tbody>
            </table></div>
        </div>
    </div>
</div>