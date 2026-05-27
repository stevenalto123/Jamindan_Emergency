<?php
require_once '../includes/auth.php';
requireAdmin();
$db   = getDB();
$csrf = generateCSRF();
$msg  = '';
$err  = '';

// ── ADD USER ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) { $err = "Invalid CSRF token."; }
    else {
        $name     = sanitize($_POST['name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role     = in_array($_POST['role'] ?? '', ['admin','user']) ? $_POST['role'] : 'user';

        if (!$name || !$email || !$password) {
            $err = "All fields are required.";
        } elseif (!validateEmail($email)) {
            $err = "Invalid email format.";
        } else {
            $pwErrors = validatePassword($password);
            if ($pwErrors) {
                $err = implode(' ', $pwErrors);
            } else {
                // Check duplicate
                $check = $db->prepare("SELECT id FROM users WHERE email = ?");
                $check->execute([$email]);
                if ($check->fetch()) {
                    $err = "Email already exists.";
                } else {
                    $hash = password_hash($password, PASSWORD_BCRYPT);
                    $stmt = $db->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
                    $stmt->execute([$name, $email, $hash, $role]);
                    logActivity($_SESSION['user_id'], "Admin added user: $email (role: $role)");
                    $msg = "User '$name' added successfully.";
                }
            }
        }
    }
}

// ── EDIT USER ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'edit') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) { $err = "Invalid CSRF token."; }
    else {
        $id   = (int)($_POST['edit_id'] ?? 0);
        $name = sanitize($_POST['name'] ?? '');
        $email= trim($_POST['email'] ?? '');
        $role = in_array($_POST['role'] ?? '', ['admin','user']) ? $_POST['role'] : 'user';
        $newpw= $_POST['new_password'] ?? '';

        if (!$id || !$name || !$email) { $err = "Missing fields."; }
        elseif (!validateEmail($email)) { $err = "Invalid email."; }
        else {
            if ($newpw) {
                $pwErr = validatePassword($newpw);
                if ($pwErr) { $err = implode(' ', $pwErr); }
                else {
                    $hash = password_hash($newpw, PASSWORD_BCRYPT);
                    $db->prepare("UPDATE users SET name=?,email=?,password=?,role=? WHERE id=?")
                       ->execute([$name,$email,$hash,$role,$id]);
                    logActivity($_SESSION['user_id'], "Admin edited user ID $id (with password change)");
                    $msg = "User updated with new password.";
                }
            } else {
                $db->prepare("UPDATE users SET name=?,email=?,role=? WHERE id=?")
                   ->execute([$name,$email,$role,$id]);
                logActivity($_SESSION['user_id'], "Admin edited user ID $id");
                $msg = "User updated.";
            }
        }
    }
}

// ── DELETE USER ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) { $err = "Invalid CSRF token."; }
    else {
        $id = (int)($_POST['del_id'] ?? 0);
        if ($id === (int)$_SESSION['user_id']) {
            $err = "You cannot delete your own account.";
        } elseif ($id > 0) {
            $db->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
            logActivity($_SESSION['user_id'], "Admin deleted user ID $id");
            $msg = "User deleted.";
        }
    }
}

$users = $db->query("SELECT id,name,email,role,created_at,password FROM users ORDER BY created_at DESC")->fetchAll();
$editUser = null;
if (!empty($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM users WHERE id=?");
    $stmt->execute([(int)$_GET['edit']]);
    $editUser = $stmt->fetch();
}

$title = 'User Management';
$page  = 'users';
include '../includes/admin_header.php';
?>

<?php if ($msg): ?><div class="alert-msg alert-success">✅ <?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert-msg alert-error">⚠ <?= htmlspecialchars($err) ?></div><?php endif; ?>

<!-- Add User -->
<div class="card">
    <div class="card-header">
        <span class="card-title">➕ Add New User</span>
    </div>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
        <input type="hidden" name="action" value="add">
        <div class="form-row">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" required maxlength="100" placeholder="Juan dela Cruz">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required maxlength="150" placeholder="juan@email.com">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required minlength="6" placeholder="Min. 6 characters">
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control">
                    <option value="user">User (Resident)</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Add User</button>
    </form>
</div>

<!-- User Table -->
<div class="card">
    <div class="card-header">
        <span class="card-title">👥 Registered Users (<?= count($users) ?>)</span>
        <span style="font-size:0.8rem;color:var(--muted)">🔒 Passwords stored as bcrypt hashes</span>
    </div>
    <table>
        <thead>
            <tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Password Hash</th><th>Created</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['name']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><span class="badge badge-<?= $u['role'] ?>-role"><?= ucfirst($u['role']) ?></span></td>
            <td><code style="font-size:0.72rem;color:var(--muted);word-break:break-all"><?= substr($u['password'],0,30) ?>...</code></td>
            <td><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
            <td>
                <div class="actions">
                    <a href="?edit=<?= $u['id'] ?>" class="btn btn-ghost btn-sm">✏ Edit</a>
                    <form method="POST" style="display:inline" onsubmit="return confirm('Delete this user?')">
                        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="del_id" value="<?= $u['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm">🗑 Delete</button>
                    </form>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Edit Modal -->
<?php if ($editUser): ?>
<div class="modal-overlay open" id="editModal">
    <div class="modal">
        <div class="modal-title">✏ Edit User</div>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="edit_id" value="<?= $editUser['id'] ?>">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($editUser['name']) ?>">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($editUser['email']) ?>">
            </div>
            <div class="form-group">
                <label>New Password <span style="color:var(--muted)">(leave blank to keep current)</span></label>
                <input type="password" name="new_password" class="form-control" placeholder="Enter new password or leave blank">
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control">
                    <option value="user" <?= $editUser['role']==='user'?'selected':'' ?>>User (Resident)</option>
                    <option value="admin" <?= $editUser['role']==='admin'?'selected':'' ?>>Admin</option>
                </select>
            </div>
            <div style="display:flex;gap:12px;margin-top:8px;">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="users.php" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php include '../includes/admin_footer.php'; ?>
