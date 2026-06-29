<?php
session_start();
require_once 'dbconnect.php';

// Access Control Protection Gate
if (!isset($_SESSION['admin_role'])) {
    header("Location: login.php");
    exit();
}

// Fetch the database rows using our exact database connection settings
$stmt = $pdo->query("SELECT Userid, User_full_name, Email_address, Access_level, Account_active FROM users ORDER BY Userid ASC");
$usersList = $stmt->fetchAll();


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Management Interface Dashboard Console</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <script src="js/bootstrap.bundle.min.js" defer></script>
</head>
<body class="bg-white">

    <header class="bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
        <div class="fs-4 fw-light text-dark">Console Management Hub</div>
        <div class="small">
            <span class="text-muted me-3">User: <strong class="text-dark"><?= htmlspecialchars($_SESSION['admin_name']); ?></strong> (<?= htmlspecialchars($_SESSION['admin_role']); ?>)</span>
            <a href="admin-process.php?action=logout" class="btn btn-sm btn-outline-danger rounded-0 fw-bold px-3">Log Out</a>
        </div>
    </header>

    <main class="container my-5">
        <h2 class="fw-light mb-4">System Account Registry Configurations</h2>
        
        <?php if (isset($_SESSION['error_msg'])): ?>
            <div class="alert alert-danger rounded-0 text-center"><?= htmlspecialchars($_SESSION['error_msg']); unset($_SESSION['error_msg']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success_msg'])): ?>
            <div class="alert alert-success rounded-0 text-center"><?= htmlspecialchars($_SESSION['success_msg']); unset($_SESSION['success_msg']); ?></div>
        <?php endif; ?>

        <div class="d-flex justify-content-end mb-3">
            <button class="btn btn-dark bg-secondary border-0 rounded-0 px-4 py-2" data-bs-toggle="modal" data-bs-target="#addModal">
                Add New User
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-hover border align-middle bg-white">
                <thead class="table-light border-bottom">
                    <tr class="text-secondary small text-uppercase">
                        <th>User ID</th>
                        <th>Full Identity Label</th>
                        <th>Email Target Address</th>
                        <th>Access Tier</th>
                        <th>Active Status</th>
                        <th class="text-center">Operational Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usersList as $u): ?>
                    <tr>
                        <td class="text-muted fw-bold"><?= htmlspecialchars($u['Userid']); ?></td>
                        <td><strong><?= htmlspecialchars($u['User_full_name']); ?></strong></td>
                        <td><?= htmlspecialchars($u['Email_address']); ?></td>
                        <td><span class="badge bg-light text-dark border rounded-0 px-2 py-1"><?= htmlspecialchars($u['Access_level']); ?></span></td>
                        <td>
                            <span class="fw-bold text-<?= $u['Account_active'] === 'Yes' ? 'success' : 'danger'; ?>">
                                <?= htmlspecialchars($u['Account_active']); ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-light border rounded-0 me-1 px-3 py-1 text-dark" 
                                    onclick="populateEditModal(<?= htmlspecialchars(json_encode($u)); ?>)"
                                    data-bs-toggle="modal" data-bs-target="#editModal">
                                Edit
                            </button>

                           <a href="admin-process.php?action=delete&id=<?= $u['Userid']; ?>&csrf_token=<?= $_SESSION['csrf_token']; ?>" 
                              class="btn btn-sm btn-danger rounded-0 px-3 py-1"
                              onclick="return confirm('Confirm profile execution drop tracking on targeted row identification key?');">
                              Delete
                            </a>
                            
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-0 border shadow-sm">
                <div class="modal-header bg-light rounded-0">
                    <h5 class="modal-title fw-light">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!--Add User Form-->
                <form action="admin-process.php" method="POST" class="modal-body p-4">
                    <input type="hidden" name="action" value="create">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Full  Name</label>
                        <input type="text" name="full_name" class="form-control rounded-0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Email Address </label>
                        <input type="email" name="email" class="form-control rounded-0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Access  Level</label>
                        <select name="access_level" class="form-select rounded-0">
                            <option value="Customer">Customer</option>
                            <option value="Salesperson">Salesperson</option>
                            <option value="Manager">Manager</option>
                            <option value="Admin">Admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Account Active Status</label>
                        <select name="account_active" class="form-select rounded-0">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Password</label>
                        <input type="password" name="password" class="form-control rounded-0" required>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-light rounded-0 border px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-secondary rounded-0 px-4">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-0 border shadow-sm">
                <div class="modal-header bg-light rounded-0">
                    <h5 class="modal-title fw-light">Modify User Profile </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!--Edit User Form-->
                <form action="admin-process.php" method="POST" class="modal-body p-4">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="userid" id="edit_userid">
                   <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Full Identity Mapping</label>
                        <input type="text" name="full_name" id="edit_name" class="form-control rounded-0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Email Target Routing</label>
                        <input type="email" name="email" id="edit_email" class="form-control rounded-0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Access  Level</label>
                        <select name="access_level" id="edit_role" class="form-select rounded-0">
                            <option value="Customer">Customer</option>
                            <option value="Salesperson">Salesperson</option>
                            <option value="Manager">Manager</option>
                            <option value="Admin">Admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Account Active Status</label>
                        <select name="account_active" id="edit_active" class="form-select rounded-0">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Change Password (Leave blank to keep existing)</label>
                        <input type="password" name="password" class="form-control rounded-0" placeholder="Enter string block to overwrite">
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-light rounded-0 border px-4" data-bs-dismiss="modal">Dismiss</button>
                        <button type="submit" class="btn btn-secondary rounded-0 px-4">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function populateEditModal(userObj) {
            document.getElementById('edit_userid').value = userObj.Userid;
            document.getElementById('edit_name').value = userObj.User_full_name;
            document.getElementById('edit_email').value = userObj.Email_address;
            document.getElementById('edit_role').value = userObj.Access_level;
            document.getElementById('edit_active').value = userObj.Account_active;
        }
    </script>
</body>
</html>