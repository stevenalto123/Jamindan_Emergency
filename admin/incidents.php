<?php
require_once '../includes/auth.php';
requireAdmin();
$db   = getDB();
$csrf = generateCSRF();
$msg  = '';
$err  = '';

// Update status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_status') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) { $err = "Invalid CSRF token."; }
    else {
        $id     = (int)($_POST['report_id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $allowed = ['pending','responding','resolved'];
        if ($id && in_array($status, $allowed)) {
            $db->prepare("UPDATE incident_reports SET status=? WHERE id=?")->execute([$status, $id]);
            logActivity($_SESSION['user_id'], "Updated incident #$id status to: $status");
            $msg = "Incident #$id status updated to '$status'.";
        }
    }
}

$incidents = $db->query(
    "SELECT ir.*, u.name AS reporter
     FROM incident_reports ir
     JOIN users u ON u.id = ir.user_id
     ORDER BY ir.created_at DESC"
)->fetchAll();

$title = 'Incident Management';
$page  = 'incidents';
include '../includes/admin_header.php';
?>

<?php if ($msg): ?><div class="alert-msg alert-success">✅ <?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert-msg alert-error">⚠ <?= htmlspecialchars($err) ?></div><?php endif; ?>

<div class="card">
    <div class="card-header">
        <span class="card-title">📋 All Incident Reports (<?= count($incidents) ?>)</span>
    </div>
    <table>
        <thead>
            <tr><th>#</th><th>Date</th><th>Type</th><th>Reporter</th><th>Location</th><th>Description</th><th>Status</th><th>Update</th></tr>
        </thead>
        <tbody>
        <?php foreach ($incidents as $r): ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= date('M j, Y g:i A', strtotime($r['created_at'])) ?></td>
            <td><?= ucfirst(htmlspecialchars($r['incident_type'])) ?></td>
            <td><?= htmlspecialchars($r['reporter']) ?></td>
            <td><?= htmlspecialchars($r['location']) ?></td>
            <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="<?= htmlspecialchars($r['description']) ?>">
                <?= htmlspecialchars(substr($r['description'],0,60)) ?>...
            </td>
            <td><span class="badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
            <td>
                <form method="POST" style="display:flex;gap:8px;align-items:center">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                    <input type="hidden" name="action" value="update_status">
                    <input type="hidden" name="report_id" value="<?= $r['id'] ?>">
                    <select name="status" class="form-control" style="padding:6px 10px;font-size:0.82rem;min-width:120px;">
                        <option value="pending"    <?= $r['status']==='pending'   ?'selected':'' ?>>Pending</option>
                        <option value="responding" <?= $r['status']==='responding'?'selected':'' ?>>Responding</option>
                        <option value="resolved"   <?= $r['status']==='resolved'  ?'selected':'' ?>>Resolved</option>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm">Save</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/admin_footer.php'; ?>
