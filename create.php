<?php
require 'functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $guid = gen_guid(8);
    $firstname = trim($_POST['firstname'] ?? '');
    $middlename = trim($_POST['middlename'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $role = trim($_POST['role'] ?? '');
    $date_registered = $_POST['date_registered'] ?? date('Y-m-d');
    $image = upload_image($_FILES['image']);

    $ins = $pdo->prepare("INSERT INTO id_holders (guid, firstname, middlename, lastname, email, phone, role, date_registered, image) VALUES (?,?,?,?,?,?,?,?,?)");
    $ins->execute([$guid, $firstname, $middlename, $lastname, $email, $phone, $role, $date_registered, $image]);

    // Generate QR code URL (verify page)
    $base_url = rtrim(get_base_url(), '/');
    $qr_url = $base_url . '/verify.php?guid=' . urlencode($guid);

    set_flash('ID created successfully! GUID: ' . $guid);
    header('Location: index.php');
    exit;
}

include 'header.php';
?>

<div class="card">
    <div class="card-header">Create ID</div>
    <div class="card-body">
        <form method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">First name</label>
                    <input class="form-control" name="firstname" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Middle name</label>
                    <input class="form-control" name="middlename">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Last name</label>
                    <input class="form-control" name="lastname" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Email</label>
                    <input class="form-control" name="email" type="email">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Phone</label>
                    <input class="form-control" name="phone">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Role</label>
                    <input class="form-control" name="role">
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Date registered</label>
                    <input class="form-control" name="date_registered" type="date" value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label">Image</label>
                    <input class="form-control" name="image" type="file" accept="image/*">
                </div>
            </div>
            <button class="btn btn-primary">Create</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>