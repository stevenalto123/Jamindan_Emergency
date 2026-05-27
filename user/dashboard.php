<?php
require_once '../includes/auth.php';
requireLogin();
$db = getDB();

$userId = $_SESSION['user_id'];

// Get user's recent reports
$myReports = $db->prepare(
    "SELECT * FROM incident_reports WHERE user_id = ? ORDER BY created_at DESC LIMIT 5"
);
$myReports->execute([$userId]);
$reports = $myReports->fetchAll();

$totalMine   = $db->prepare("SELECT COUNT(*) FROM incident_reports WHERE user_id=?");
$totalMine->execute([$userId]);
$totalMine = $totalMine->fetchColumn();

$pendingMine = $db->prepare("SELECT COUNT(*) FROM incident_reports WHERE user_id=? AND status='pending'");
$pendingMine->execute([$userId]);
$pendingMine = $pendingMine->fetchColumn();

$title = 'Dashboard';
$page  = 'dashboard';
include '../includes/user_header.php';
?>


<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:18px;margin-bottom:28px;">
    <div class="card" style="margin-bottom:0;text-align:center;padding:22px;">
        <div style="font-size:2rem;font-family:'Oswald',sans-serif;font-weight:700;color:#fff"><?= $totalMine ?></div>
        <div style="color:var(--muted);font-size:0.8rem;text-transform:uppercase;letter-spacing:1px;margin-top:4px">My Reports</div>
    </div>
    <div class="card" style="margin-bottom:0;text-align:center;padding:22px;">
        <div style="font-size:2rem;font-family:'Oswald',sans-serif;font-weight:700;color:var(--yellow)"><?= $pendingMine ?></div>
        <div style="color:var(--muted);font-size:0.8rem;text-transform:uppercase;letter-spacing:1px;margin-top:4px">Pending</div>
    </div>
    <div class="card" style="margin-bottom:0;text-align:center;padding:22px;">
        <div style="font-size:2rem;font-family:'Oswald',sans-serif;font-weight:700;color:var(--red)">911</div>
        <div style="color:var(--muted);font-size:0.8rem;text-transform:uppercase;letter-spacing:1px;margin-top:4px">Emergency</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">📋 My Recent Reports</span>
        <a href="report.php" class="btn btn-primary" style="padding:8px 18px;font-size:0.88rem">+ New Report</a>
    </div>
    <?php if (empty($reports)): ?>
        <p style="color:var(--muted);text-align:center;padding:20px">No reports yet. <a href="report.php" style="color:var(--red)">Submit your first report</a>.</p>
    <?php else: ?>
    <table>
        <thead><tr><th>Date</th><th>Type</th><th>Location</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($reports as $r): ?>
        <tr>
            <td><?= date('M j, Y g:i A', strtotime($r['created_at'])) ?></td>
            <td><?= ucfirst(htmlspecialchars($r['incident_type'])) ?></td>
            <td><?= htmlspecialchars($r['location']) ?></td>
            <td><span class="badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<!-- Hotlines -->
<div class="card">
    <div class="card-header"><span class="card-title">📞 Emergency Hotlines</span></div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px">
        <?php
        $lines = [
            ['🚔','Philippine National Police','911'],
            ['🚒','Bureau of Fire Protection','911'],
            ['🏥','MDRRMO Jamindan','0912-345-6789'],
        ];
        foreach ($lines as $l): ?>
        <div style="background:var(--card2);border:1px solid var(--border2);border-radius:10px;padding:20px;text-align:center">
            <div style="font-size:2.2rem;margin-bottom:10px"><?= $l[0] ?></div>
            <div style="color:var(--muted);font-size:0.85rem;margin-bottom:6px"><?= $l[1] ?></div>
            <div style="font-family:'Oswald',sans-serif;font-size:1.6rem;color:#fff;margin-bottom:12px"><?= $l[2] ?></div>
            <a href="tel:<?= $l[2] ?>" style="display:block;background:linear-gradient(135deg,var(--red),var(--red2));color:#fff;padding:9px;border-radius:7px;text-decoration:none;font-size:0.88rem;font-weight:600">Call Now</a>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include '../includes/user_footer.php'; ?>
