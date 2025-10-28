<?php
require 'functions.php';
require_login();
$id = $_GET['id'] ?? null;
$stmt = $pdo->prepare("SELECT * FROM id_holders WHERE id = ?");
$stmt->execute([$id]);
$rec = $stmt->fetch();
if (!$rec) {
    set_flash('Record not found');
    header('Location: index.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = $_POST['firstname'] ?? '';
    $middlename = $_POST['middlename'] ?? '';
    $lastname = $_POST['lastname'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $role = $_POST['role'] ?? '';
    $date_registered = $_POST['date_registered'] ?? date('Y-m-d');
    $image = $rec['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $new = upload_image($_FILES['image']);
        if ($new)
            $image = $new;
    }
    $up = $pdo->prepare("UPDATE id_holders SET firstname=?, middlename=?, lastname=?, email=?, phone=?, role=?, date_registered=?, image=? WHERE id=?");
    $up->execute([$firstname, $middlename, $lastname, $email, $phone, $role, $date_registered, $image, $id]);
    set_flash('Updated');
    header('Location: index.php');
    exit;
}
include 'header.php';
?>
<div class="card">
    <div class="card-header">Edit ID (GUID: <?php echo htmlspecialchars($rec['guid']); ?>)</div>
    <div class="card-body">
        <form method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">First name</label>
                    <input class="form-control" name="firstname" required
                        value="<?php echo htmlspecialchars($rec['firstname']); ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Middle name</label>
                    <input class="form-control" name="middlename"
                        value="<?php echo htmlspecialchars($rec['middlename']); ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Last name</label>
                    <input class="form-control" name="lastname" required
                        value="<?php echo htmlspecialchars($rec['lastname']); ?>">
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Email</label>
                    <input class="form-control" name="email" type="email"
                        value="<?php echo htmlspecialchars($rec['email']); ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Phone</label>
                    <input class="form-control" name="phone" value="<?php echo htmlspecialchars($rec['phone']); ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Role</label>
                    <input class="form-control" name="role" value="<?php echo htmlspecialchars($rec['role']); ?>">
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Date registered</label>
                    <input class="form-control" name="date_registered" type="date"
                        value="<?php echo htmlspecialchars($rec['date_registered']); ?>">
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label">Image (leave blank to keep)</label>
                    <input class="form-control" name="image" type="file" accept="image/*">
                    <?php if ($rec['image']): ?>
                        <img src="<?php echo htmlspecialchars($rec['image']); ?>" style="height:80px;margin-top:10px;">
                    <?php endif; ?>
                </div>
            </div>
            <button class="btn btn-primary">Save</button>
        </form>
    </div>
</div>
<?php include 'footer.php'; ?>