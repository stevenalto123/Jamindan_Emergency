<?php
require_once '../includes/auth.php';
requireAdmin();
$db = getDB();

$logs = $db->query(
    "SELECT al.*, u.name AS uname, u.role AS urole
     FROM activity_logs al
     LEFT JOIN users u ON u.id = al.user_id
     ORDER BY al.timestamp DESC
     LIMIT 200"
)->fetchAll();

$title = 'Activity Logs';
$page  = 'logs';
include '../includes/admin_header.php';
?>

<div class="card">
    <div class="card-header">
        <span class="card-title">🗂 Activity Logs — Last 200 Records</span>
        <span style="font-size:0.8rem;color:var(--muted)">Accounting / AAA Framework</span>
    </div>
    <table>
        <thead>
            <tr><th>#</th><th>Timestamp</th><th>User</th><th>Role</th><th>Activity</th></tr>
        </thead>
        <tbody>
        <?php foreach ($logs as $l): ?>
        <tr>
            <td><?= $l['id'] ?></td>
            <td><?= date('M j, Y g:i:s A', strtotime($l['timestamp'])) ?></td>
            <td><?= htmlspecialchars($l['uname'] ?? '—') ?></td>
            <td>
                <?php if ($l['urole']): ?>
                    <span class="badge badge-<?= $l['urole'] ?>-role"><?= ucfirst($l['urole']) ?></span>
                <?php else: ?>
                    <span style="color:var(--muted)">—</span>
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($l['activity']) ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/admin_footer.php'; ?>
