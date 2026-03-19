<?php // views/student/chat.php ?>
<div class="row g-4" style="height:calc(100vh - 200px)">
    <div class="col-md-4 d-flex flex-column" data-aos="fade-up">
        <div class="chart-card flex-grow-1 d-flex flex-column">
            <div class="chart-header"><span class="chart-title"><i class="bi bi-chat-dots me-2"></i>Connections</span></div>
            <div class="p-3" style="flex:1;overflow-y:auto">
                <input type="text" class="form-control mb-2" placeholder="🔍 Search..." id="chatSearch" onkeyup="filterContacts(this.value)">
                <div id="contactList">
                <?php foreach ($connections??[] as $conn): ?>
                    <a href="/placement/student/chat?user=<?= $conn['connection_user_id'] ?>&type=<?= $conn['connection_type'] ?>" class="d-flex align-items-center gap-2 p-2 rounded mb-1 text-decoration-none <?= ($activeId??null)==$conn['connection_user_id']?'bg-primary bg-opacity-10':'' ?>" style="transition:.15s" onmouseover="this.style.background='rgba(37,99,235,0.1)'" onmouseout="this.style.background='<?= ($activeId??null)==$conn['connection_user_id']?'rgba(37,99,235,0.1)':'transparent' ?>'">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:38px;height:38px;background:var(--primary);font-weight:700">
                            <?= strtoupper(substr($conn['name']??'?',0,1)) ?>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <div class="small fw-semibold text-truncate"><?= htmlspecialchars($conn['name']??'') ?></div>
                            <div class="text-muted" style="font-size:.7rem"><?= ucfirst($conn['connection_type']??'') ?></div>
                        </div>
                        <?php if ($conn['unread_count']??0): ?>
                            <span class="badge bg-danger rounded-pill"><?= $conn['unread_count'] ?></span>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
                <?php if (empty($connections)): ?><p class="text-muted small text-center py-3">No connections yet.</p><?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8 d-flex flex-column" data-aos="fade-up" data-aos-delay="100">
        <div class="chart-card flex-grow-1 d-flex flex-column">
            <?php if (!empty($activeUser)): ?>
            <div class="chart-header"><span class="chart-title"><?= htmlspecialchars($activeUser['name']??'') ?></span></div>
            <!-- Messages -->
            <div class="flex-grow-1 p-3" style="overflow-y:auto;display:flex;flex-direction:column;gap:.5rem" id="msgArea">
                <?php foreach ($messages??[] as $msg):
                    $mine = $msg['sender_id'] === ($userId??0);
                ?>
                <div class="d-flex <?= $mine?'justify-content-end':'' ?>">
                    <div class="p-2 px-3 rounded-3" style="max-width:70%;background:<?=$mine?'var(--primary)':'var(--bg-elevated)'?>;border-radius:<?=$mine?'16px 16px 4px 16px':'16px 16px 16px 4px'?>!important">
                        <div class="small"><?= htmlspecialchars($msg['message']) ?></div>
                        <div style="font-size:.65rem;opacity:.6;text-align:right;margin-top:2px"><?= date('g:i A', strtotime($msg['created_at'])) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <!-- Send -->
            <div class="border-top p-3" style="border-color:rgba(255,255,255,0.07)!important">
                <form method="POST" action="/placement/student/chat/send" class="d-flex gap-2">
                    <input type="hidden" name="csrf_token" value="<?=$csrf??''?>">
                    <input type="hidden" name="receiver_id" value="<?= $activeUser['user_id']??'' ?>">
                    <input type="hidden" name="receiver_type" value="<?= $activeUser['type']??'' ?>">
                    <input type="text" name="message" class="form-control" placeholder="Type a message..." required autocomplete="off">
                    <button class="btn btn-primary px-3"><i class="bi bi-send-fill"></i></button>
                </form>
            </div>
            <?php else: ?>
            <div class="flex-grow-1 d-flex align-items-center justify-content-center text-muted">
                <div class="text-center">
                    <i class="bi bi-chat-dots display-4 d-block mb-3 opacity-25"></i>
                    <p class="small">Select a connection to start chatting</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<script>
// Auto scroll to bottom
const ma = document.getElementById('msgArea');
if (ma) ma.scrollTop = ma.scrollHeight;
function filterContacts(q) {
    document.querySelectorAll('#contactList a').forEach(a => {
        a.style.display = a.querySelector('.fw-semibold')?.textContent.toLowerCase().includes(q.toLowerCase()) ? '' : 'none';
    });
}
</script>