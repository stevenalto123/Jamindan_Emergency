<?php
require_once '../includes/auth.php';
requireLogin();
$db = getDB();

$stmt = $db->prepare(
    "SELECT * FROM incident_reports WHERE user_id = ? ORDER BY created_at DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$reports = $stmt->fetchAll();

$title = 'My Reports';
$page  = 'my_reports';
include '../includes/user_header.php';
?>

<div class="card">
    <div class="card-header">
        <span class="card-title">📋 My Incident Reports</span>
        <a href="report.php" class="btn btn-primary" style="padding:8px 18px;font-size:0.88rem">+ New Report</a>
    </div>
    <?php if (empty($reports)): ?>
        <p style="color:var(--muted);text-align:center;padding:30px">You have no reports yet.</p>
    <?php else: ?>
    <table>
        <thead><tr><th>#</th><th>Date</th><th>Type</th><th>Location</th><th>Description</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($reports as $r): ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= date('M j, Y g:i A', strtotime($r['created_at'])) ?></td>
            <td><?= ucfirst(htmlspecialchars($r['incident_type'])) ?></td>
            <td><?= htmlspecialchars($r['location']) ?></td>
            <td style="max-width:250px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                <?= htmlspecialchars(substr($r['description'],0,70)) ?>...
            </td>
            <td>
                <span class="badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span>
                <?php if ($r['status'] === 'pending'): ?>
                    <span style="font-size:0.75rem;color:var(--muted);display:block;margin-top:3px">Waiting for response</span>
                <?php elseif ($r['status'] === 'responding'): ?>
                    <span style="font-size:0.75rem;color:var(--blue);display:block;margin-top:3px">Responders en route</span>
                <?php else: ?>
                    <span style="font-size:0.75rem;color:var(--green);display:block;margin-top:3px">Incident closed</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php include '../includes/user_footer.php'; ?>
