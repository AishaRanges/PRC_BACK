<?php
session_start();
require 'database.php';

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add
    if (isset($_POST['add_role_name'])) {
        $role_name = trim($_POST['add_role_name']);
        if ($role_name !== '') {
            $stmt = $conn->prepare("INSERT INTO roles (role_name) VALUES (?)");
            $stmt->bind_param("s", $role_name);
            $stmt->execute();
        }
        header("Location: update user_role.php");
        exit;
    }
    // Edit
    if (isset($_POST['edit_id'], $_POST['edit_role_name'])) {
        $role_id = $_POST['edit_id'];
        $role_name = trim($_POST['edit_role_name']);
        if ($role_name !== '') {
            $stmt = $conn->prepare("UPDATE roles SET role_name = ? WHERE id = ?");
            $stmt->bind_param("si", $role_name, $role_id);
            $stmt->execute();
        }
        header("Location: update user_role.php");
        exit;
    }
    // Delete
    if (isset($_POST['delete_id'])) {
        $role_id = $_POST['delete_id'];
        $stmt = $conn->prepare("DELETE FROM roles WHERE id = ?");
        $stmt->bind_param("i", $role_id);
        $stmt->execute();
        header("Location: update user_role.php");
        exit;
    }
}

$result = $conn->query("SELECT id, role_name FROM roles ORDER BY id ASC");
$roles = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Roles</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: #f5f6fa;
        }
        .sidebar {
            width: 260px;
            background: #fff;
            border-right: 1px solid #ececec;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
        }
        .sidebar .logo {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            margin-bottom: 8px;
        }
        .sidebar .sidebar-title {
            font-size: 1.3rem;
            font-weight: 800;
            color: #e11d48;
        }
        .sidebar .sidebar-section {
            padding: 32px 0 0 0;
            text-align: center;
        }
        .sidebar .sidebar-section .sidebar-user {
            font-weight: bold;
            color: #22223b;
        }
        .sidebar .sidebar-section .sidebar-role {
            color: #888;
            font-size: 0.95rem;
        }
        .sidebar .nav-link {
            color: #22223b;
            font-weight: 500;
            border-radius: 8px;
            margin-bottom: 4px;
            padding: 10px 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar .nav-link.active, .sidebar .nav-link:hover {
            background: #fde4ec;
            color: #e11d48;
        }
        .sidebar .logout {
            color: #e11d48;
            font-weight: 700;
            border-top: 1px solid #f3f3f3;
            margin-top: 32px;
            padding: 16px 24px 0 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .main-content {
            margin-left: 260px;
            padding: 48px 32px;
            min-height: 100vh;
            background: #f5f6fa;
        }
        .roles-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 2px 16px rgba(0,0,0,0.04);
            padding: 36px 32px;
        }
        .roles-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: #22223b;
        }
        .roles-list-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #16a34a;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .add-role-btn {
            background: #e11d48;
            color: #fff;
            font-weight: 700;
            border-radius: 8px;
            padding: 10px 24px;
            border: none;
            transition: background 0.2s;
        }
        .add-role-btn:hover {
            background: #be185d;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .action-btn {
            background: none;
            border: none;
            color: #2563eb;
            font-size: 1.2rem;
            margin-right: 8px;
            transition: color 0.2s;
        }
        .action-btn.delete {
            color: #e11d48;
        }
        .action-btn.delete:hover {
            color: #be185d;
        }
        .action-btn.edit:hover {
            color: #f59e42;
        }
        .modal-content {
            border-radius: 18px;
        }
    </style>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div class="roles-title">Manage Roles</div>
        <button class="add-role-btn" data-bs-toggle="modal" data-bs-target="#addRoleModal"><i class="fa-solid fa-plus"></i> Add Role</button>
    </div>
    <div class="roles-card">
        <div class="roles-list-title mb-4"><i class="fa-solid fa-list-check"></i> Roles List</div>
        <table class="table">
            <thead>
                <tr style="background:#f3f4f6;">
                    <th>ROLE ID</th>
                    <th>ROLE NAME</th>
                    <th class="text-center">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($roles as $role): ?>
                <tr>
                    <td><?php echo $role['id']; ?></td>
                    <td><?php echo htmlspecialchars($role['role_name']); ?></td>
                    <td class="text-center">
                        <form method="post" class="d-inline" style="display:inline;">
                            <input type="hidden" name="edit_id" value="<?php echo $role['id']; ?>">
                            <input type="text" name="edit_role_name" value="<?php echo htmlspecialchars($role['role_name']); ?>" style="display:none;width:120px;" class="form-control form-control-sm d-inline-block" required>
                            <button type="button" class="action-btn edit" title="Edit" onclick="toggleEdit(this)"><i class="fa-solid fa-pen-to-square"></i></button>
                            <button type="submit" class="action-btn save" title="Save" style="display:none;"><i class="fa-solid fa-floppy-disk"></i></button>
                        </form>
                        <form method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this role?')" style="display:inline;">
                            <input type="hidden" name="delete_id" value="<?php echo $role['id']; ?>">
                            <button type="submit" class="action-btn delete" title="Delete"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Add Role Modal -->
<div class="modal fade" id="addRoleModal" tabindex="-1" aria-labelledby="addRoleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addRoleModalLabel"><i class="fa-solid fa-plus"></i> Add New Role</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="post">
        <div class="modal-body">
          <input type="text" name="add_role_name" class="form-control" placeholder="Role Name" required>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn add-role-btn">Add Role</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleEdit(btn) {
    var form = btn.closest('form');
    var input = form.querySelector('input[type="text"]');
    var saveBtn = form.querySelector('.save');
    if (input.style.display === 'none' || input.style.display === '') {
        input.style.display = 'inline-block';
        saveBtn.style.display = 'inline-block';
        btn.style.display = 'none';
        input.focus();
    } else {
        input.style.display = 'none';
        saveBtn.style.display = 'none';
        btn.style.display = 'inline-block';
    }
}
</script>
</body>
</html>
