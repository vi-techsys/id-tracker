<?php
require 'functions.php';
require_login();
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM id_holders WHERE id = ?");
$stmt->execute([$id]);
$r = $stmt->fetch();
if (!$r) {
    set_flash('Not found');
    header('Location: index.php');
    exit;
}
include 'header.php';
?>
<div class="card mb-3">
    <div class="card-header">View ID - <?php echo htmlspecialchars($r['firstname'] . ' ' . $r['lastname']); ?></div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <?php if ($r['image']): ?>
                    <img src="<?php echo htmlspecialchars($r['image']); ?>" class="img-thumbnail">
                <?php else: ?>
                    <div class="border p-5 text-center">No image</div>
                <?php endif; ?>
            </div>
            <div class="col-md-8">
                <h5>GUID: <?php echo htmlspecialchars($r['guid']); ?></h5>
                <p><strong>Name:</strong>
                    <?php echo htmlspecialchars($r['firstname'] . ' ' . ($r['middlename'] ?: '') . ' ' . $r['lastname']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($r['email']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($r['phone']); ?></p>
                <p><strong>Role:</strong> <?php echo htmlspecialchars($r['role']); ?></p>
                <p><strong>Date registered:</strong> <?php echo htmlspecialchars($r['date_registered']); ?></p>

                <div>
                    <h6>QR Code (GUID)</h6>
                    <div id="qrcode"></div>
                    <button class="btn btn-sm btn-outline-secondary mt-2" id="downloadQr">Download QR</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Generate QR using ZXing Browser library. We'll encode the GUID.
    (function () {
        const guid = <?php echo json_encode($r['guid']); ?>;
        // Use a simple canvas-based QR generator using the library's encoder.
        // The zxing-js/browser package is primarily for decoding; for generation we can use a small JS fallback.
        // We'll create a canvas and use an external small QR encoder if ZXing doesn't expose encoder.

        // Fallback: simple QR generation using QRCode.js (small library embed)
        // We'll inject QRCode library (https://davidshimjs.github.io/qrcodejs/) dynamically.
        function loadScript(url, cb) {
            const s = document.createElement('script'); s.src = url; s.onload = cb; document.head.appendChild(s);
        }
        loadScript('https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js', function () {
            const q = new QRCode(document.getElementById('qrcode'), { text: guid, width: 200, height: 200 });
            document.getElementById('downloadQr').addEventListener('click', function () {
                const img = document.querySelector('#qrcode img');
                if (img) {
                    const src = img.src;
                    const a = document.createElement('a'); a.href = src; a.download = guid + '.png'; a.click();
                } else {
                    // canvas fallback
                    const canvas = document.querySelector('#qrcode canvas');
                    if (canvas) {
                        const a = document.createElement('a'); a.href = canvas.toDataURL('image/png'); a.download = guid + '.png'; a.click();
                    }
                }
            });
        });
    })();
</script>

<?php include 'footer.php'; ?>