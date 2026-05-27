<?php
require_once '../includes/auth.php';
requireLogin();
$db   = getDB();
$csrf = generateCSRF();
$msg  = '';
$err  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        $err = "Invalid request. Please refresh and try again.";
    } else {
        $type     = $_POST['incident_type'] ?? '';
        $desc     = sanitize($_POST['description'] ?? '');
        $location = sanitize($_POST['location'] ?? '');

        $allowed_types = ['fire','flood','accident','crime','other'];
        if (!in_array($type, $allowed_types)) { $err = "Invalid incident type."; }
        elseif (strlen($desc) < 10)            { $err = "Please provide a more detailed description (min 10 characters)."; }
        elseif (empty($location))              { $err = "Location is required."; }
        else {
            $stmt = $db->prepare(
                "INSERT INTO incident_reports (user_id, incident_type, description, location, status)
                 VALUES (?, ?, ?, ?, 'pending')"
            );
            $stmt->execute([$_SESSION['user_id'], $type, $desc, $location]);
            logActivity($_SESSION['user_id'], "Submitted incident report: $type at $location");
            $msg = "Your report has been submitted! Authorities have been notified.";
        }
    }
}

$title = 'Report Incident';
$page  = 'report';
include '../includes/user_header.php';
?>

<div class="card">
    <div class="card-header">
        <span class="card-title">🚨 Submit Incident Report</span>
        <span style="font-size:0.8rem;color:var(--muted)">Logged as: <?= htmlspecialchars($_SESSION['user_name']) ?></span>
    </div>

    <?php if ($msg): ?>
        <div class="alert-msg alert-success">✅ <?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
    <?php if ($err): ?>
        <div class="alert-msg alert-error">⚠ <?= htmlspecialchars($err) ?></div>
    <?php endif; ?>

    <form method="POST" id="reportForm">
        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">

        <div class="form-row">
            <div class="form-group">
                <label>Incident Type *</label>
                <select name="incident_type" class="form-control" required>
                    <option value="">— Select Type —</option>
                    <option value="fire">🔥 Fire</option>
                    <option value="flood">🌊 Flood</option>
                    <option value="accident">🚗 Accident</option>
                    <option value="crime">🚨 Crime</option>
                    <option value="other">📋 Other</option>
                </select>
            </div>
            <div class="form-group">
                <label>Location *</label>
                <div style="display:flex;gap:8px">
                    <input type="text" name="location" id="locationInput" class="form-control" required
                           placeholder="Barangay or address..." style="flex:1">
                    <button type="button" class="btn btn-ghost" onclick="getLocation()" style="white-space:nowrap;padding:11px 14px">
                        📍 Detect
                    </button>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Incident Description * <span style="color:var(--muted);font-weight:400">(min 10 characters)</span></label>
            <textarea name="description" class="form-control" rows="5"
                      required minlength="10"
                      placeholder="Describe what happened, how many people affected, immediate dangers..."></textarea>
        </div>

        <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap">
            <button type="submit" class="btn btn-primary">🚨 Submit Emergency Report</button>
            <span style="color:var(--muted);font-size:0.85rem">Your report will be reviewed immediately.</span>
        </div>
    </form>
</div>

<div class="card" style="background:rgba(245,166,35,0.05);border-color:rgba(245,166,35,0.2)">
    <div style="display:flex;gap:14px;align-items:flex-start">
        <span style="font-size:1.8rem">⚠</span>
        <div>
            <strong style="color:var(--yellow)">Important</strong>
            <p style="color:var(--muted);font-size:0.9rem;margin-top:4px">
                For life-threatening emergencies, call <strong style="color:#fff">911</strong> immediately.
                This form is for reporting — not a replacement for calling emergency services.
            </p>
        </div>
    </div>
</div>

<script>
function getLocation() {
    if (!navigator.geolocation) {
        alert('Geolocation is not supported by your browser.');
        return;
    }
    const btn = document.querySelector('[onclick="getLocation()"]');
    btn.textContent = '⏳ Getting...';
    btn.disabled = true;

    navigator.geolocation.getCurrentPosition(
        function(pos) {
            const lat = pos.coords.latitude.toFixed(6);
            const lng = pos.coords.longitude.toFixed(6);
            document.getElementById('locationInput').value = `Lat: ${lat}, Lng: ${lng}`;
            btn.textContent = '✅ Detected';
            btn.disabled = false;
        },
        function(err) {
            alert('Could not get location: ' + err.message);
            btn.textContent = '📍 Detect';
            btn.disabled = false;
        }
    );
}
</script>

<?php include '../includes/user_footer.php'; ?>
