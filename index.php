<?php
require 'functions.php';
require_login();
$stmt = $pdo->query("SELECT id, guid, firstname, lastname, role, date_registered FROM id_holders ORDER BY created_at DESC");
$rows = $stmt->fetchAll();
include 'header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Registered IDs</h3>
    <a class="btn btn-success" href="create.php">New ID</a>
</div>
<table class="table table-striped">
    <thead>
        <tr>
            <th>GUID</th>
            <th>Name</th>
            <th>Role</th>
            <th>Date Registered</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?php echo htmlspecialchars($r['guid']); ?></td>
                <td><?php echo htmlspecialchars($r['firstname'] . ' ' . $r['lastname']); ?></td>
                <td><?php echo htmlspecialchars($r['role']); ?></td>
                <td><?php echo htmlspecialchars($r['date_registered']); ?></td>
                <td>
                    <a class="btn btn-sm btn-primary" href="view.php?id=<?php echo $r['id']; ?>">View</a>
                    <a class="btn btn-sm btn-warning" href="edit.php?id=<?php echo $r['id']; ?>">Edit</a>
                    <a class="btn btn-sm btn-danger" href="delete.php?id=<?php echo $r['id']; ?>"
                        onclick="return confirm('Delete this ID?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php include 'footer.php'; ?>