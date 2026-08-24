<?php
// admin/views/messages.php
$pageTitle = 'Contact Messages Inbox';
include __DIR__ . '/../includes/header.php';
?>
<div class="admin-content-header" style="margin-bottom: 30px;">
    <h1>Messages Inbox</h1>
</div>

<?php if (isset($_SESSION['admin_flash'])): ?>
    <div class="alert alert-success" style="margin-bottom: 20px;"><?= htmlspecialchars($_SESSION['admin_flash']); unset($_SESSION['admin_flash']); ?></div>
<?php endif; ?>

<div class="admin-table-responsive" style="background: var(--bg-white); padding: 25px; border-radius: 8px; box-shadow: var(--shadow-sm);">
    <table class="admin-table" style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="border-bottom: 2px solid #eee; height: 50px;">
                <th style="padding: 12px 10px; width: 60px;">Status</th>
                <th style="padding: 12px 10px; width: 150px;">Date Received</th>
                <th style="padding: 12px 10px; width: 180px;">From</th>
                <th style="padding: 12px 10px; width: 200px;">Subject</th>
                <th style="padding: 12px 10px; text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($messages)): ?>
                <?php foreach ($messages as $msg): ?>
                <!-- Message Header Row -->
                <tr style="border-bottom: 1px solid #eee; height: 55px; background: <?= !$msg['is_read'] ? '#f5f9fc' : 'none' ?>;">
                    <td style="padding: 10px; text-align: center;">
                        <span class="status-indicator" style="display:inline-block; width:10px; height:10px; border-radius:50%; background: <?= !$msg['is_read'] ? '#007bff' : '#ccc' ?>" title="<?= !$msg['is_read'] ? 'Unread' : 'Read' ?>"></span>
                    </td>
                    <td style="padding: 10px; font-size: 0.9rem;"><?= date('M d, Y H:i', strtotime($msg['created_at'])) ?></td>
                    <td style="padding: 10px;">
                        <strong><?= htmlspecialchars($msg['full_name']) ?></strong>
                        <small style="display:block; color:#666;"><?= htmlspecialchars($msg['email']) ?></small>
                        <?php if ($msg['phone']): ?>
                            <small style="display:block; color:#888;"><i class="fas fa-phone-alt" style="font-size:0.75rem;"></i> <?= htmlspecialchars($msg['phone']) ?></small>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 10px; font-weight: <?= !$msg['is_read'] ? '700' : 'normal' ?>;">
                        <?= htmlspecialchars($msg['subject']) ?>
                    </td>
                    <td style="padding: 10px; text-align: right; white-space: nowrap;">
                        <button onclick="toggleMessageContent(<?= (int)$msg['id'] ?>)" class="btn btn-outline" style="border-radius: 4px; padding: 4px 10px; border: 1px solid #7f8c8d; color: #7f8c8d; font-size: 0.85rem; margin-right: 8px;"><i class="fas fa-eye"></i> View</button>
                        <?php if (!$msg['is_read']): ?>
                            <a href="<?= ADMIN_URL ?>message/read/<?= (int)$msg['id'] ?>" class="btn btn-primary" style="border-radius: 4px; padding: 4px 10px; font-size: 0.85rem; margin-right: 8px;"><i class="fas fa-check"></i> Read</a>
                        <?php endif; ?>
                        <a href="<?= ADMIN_URL ?>message/delete/<?= (int)$msg['id'] ?>" onclick="return confirm('Delete this message permanently?')" style="color: #c0392b; font-weight: 500;"><i class="fas fa-trash-alt"></i> Delete</a>
                    </td>
                </tr>
                
                <!-- Expanded Message Content Row -->
                <tr id="msg-content-<?= (int)$msg['id'] ?>" style="display: none; background: #fafafa; border-bottom: 1px solid #eee;">
                    <td colspan="5" style="padding: 20px 40px; line-height: 1.6;">
                        <div style="background: #fff; padding: 20px; border-radius: 6px; border: 1px solid #ddd; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);">
                            <h4 style="margin-bottom: 10px; color:var(--dark); font-size:1.05rem;">Message Detail:</h4>
                            <p style="white-space: pre-wrap; color: #444; font-size:1rem;"><?= htmlspecialchars($msg['message']) ?></p>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="padding: 30px; text-align: center; color: #999;">
                        <i class="far fa-envelope-open" style="font-size: 3rem; margin-bottom: 15px; color:#ccc;"></i>
                        <p>No messages found in your inbox.</p>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function toggleMessageContent(id) {
    const contentRow = document.getElementById('msg-content-' + id);
    if (contentRow) {
        if (contentRow.style.display === 'none') {
            contentRow.style.display = 'table-row';
        } else {
            contentRow.style.display = 'none';
        }
    }
}
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
