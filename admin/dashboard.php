<?php
require_once '../includes/auth.php';
requireAdmin();
$db = getDB();

$title = 'Dashboard';
$page  = 'dashboard';

// Stats
$totalUsers     = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalIncidents = $db->query("SELECT COUNT(*) FROM incident_reports")->fetchColumn();
$pending        = $db->query("SELECT COUNT(*) FROM incident_reports WHERE status='pending'")->fetchColumn();
$resolved       = $db->query("SELECT COUNT(*) FROM incident_reports WHERE status='resolved'")->fetchColumn();

// Recent incidents
$recentIncidents = $db->query(
    "SELECT ir.*, u.name AS reporter
     FROM incident_reports ir
     JOIN users u ON u.id = ir.user_id
     ORDER BY ir.created_at DESC LIMIT 5"
)->fetchAll();

// Recent logs
$recentLogs = $db->query(
    "SELECT al.*, u.name AS uname
     FROM activity_logs al
     LEFT JOIN users u ON u.id = al.user_id
     ORDER BY al.timestamp DESC LIMIT 5"
)->fetchAll();

include '../includes/admin_header.php';
?>

<div class="stats-row">
    <div class="stat">
        <div class="stat-label">Total Users</div>
        <div class="stat-val"><?= $totalUsers ?></div>
        <div class="stat-sub">Registered accounts</div>
    </div>
    <div class="stat">
        <div class="stat-label">Total Incidents</div>
        <div class="stat-val"><?= $totalIncidents ?></div>
        <div class="stat-sub">All time</div>
    </div>
    <div class="stat">
        <div class="stat-label">Pending</div>
        <div class="stat-val" style="color:var(--yellow)"><?= $pending ?></div>
        <div class="stat-sub">Needs response</div>
    </div>
    <div class="stat">
        <div class="stat-label">Resolved</div>
        <div class="stat-val" style="color:var(--green)"><?= $resolved ?></div>
        <div class="stat-sub">Closed incidents</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">📋 Recent Incident Reports</span>
        <a href="incidents.php" class="btn btn-ghost btn-sm">View All</a>
    </div>
    <table>
        <thead><tr><th>Date</th><th>Type</th><th>Reporter</th><th>Location</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($recentIncidents as $r): ?>
        <tr>
            <td><?= date('M j, Y g:i A', strtotime($r['created_at'])) ?></td>
            <td><?= ucfirst(htmlspecialchars($r['incident_type'])) ?></td>
            <td><?= htmlspecialchars($r['reporter']) ?></td>
            <td><?= htmlspecialchars($r['location']) ?></td>
            <td><span class="badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">🗂 Recent Activity Logs</span>
        <a href="logs.php" class="btn btn-ghost btn-sm">View All</a>
    </div>
    <table>
        <thead><tr><th>Timestamp</th><th>User</th><th>Activity</th></tr></thead>
        <tbody>
        <?php foreach ($recentLogs as $l): ?>
        <tr>
            <td><?= date('M j, Y g:i A', strtotime($l['timestamp'])) ?></td>
            <td><?= htmlspecialchars($l['uname'] ?? 'System') ?></td>
            <td><?= htmlspecialchars($l['activity']) ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/admin_footer.php'; ?>
