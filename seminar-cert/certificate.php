<?php
declare(strict_types=1);
require_once __DIR__ . '/includes_storage.php';

$id = trim((string) ($_GET['id'] ?? ''));
$record = find_registration_by_id($id);

if ($record === null) {
    http_response_code(404);
    $recipientName = 'Certificate Not Found';
    $sessionKey = 'morning';
} else {
    $recipientName = (string) $record['name'];
    $sessionKey = normalize_session((string) ($record['session'] ?? 'morning'));
}

$bgUrl = 'design.php?s=' . rawurlencode($sessionKey) . '&v=' . rawurlencode($id !== '' ? $id : 'default');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Certificate - <?= e($recipientName) ?></title>
<style>
  @font-face {
    font-family: 'Script';
    src: url('assets/fonts/great-vibes-latin-400-normal.woff2') format('woff2');
    font-display: block;
  }
  @page { size: A4 landscape; margin: 0; }
  *, *::before, *::after { box-sizing: border-box; }
  html, body { margin: 0; padding: 0; }
  body { background: #ece8e1; font-family: system-ui, Arial, sans-serif; }
  .toolbar { text-align: center; padding: 16px 12px 12px; }
  .toolbar button {
    background: #7a1115;
    color: #fff;
    border: 0;
    padding: 12px 28px;
    border-radius: 999px;
    font-size: 16px;
    cursor: pointer;
    box-shadow: 0 3px 10px rgba(0, 0, 0, .25);
  }
  .toolbar button:hover { background: #951a1f; }
  .toolbar small { display: block; margin-top: 8px; color: #6b6258; font-size: 13px; }
  .stage { display: flex; justify-content: center; padding: 0 12px 28px; }
  .scaler { position: relative; overflow: hidden; background: #fff; box-shadow: 0 10px 40px rgba(0, 0, 0, .28); }
  .cert {
    position: absolute;
    left: 0;
    top: 0;
    width: 2000px;
    height: 1414px;
    transform-origin: 0 0;
    overflow: hidden;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
  }
  .cert > * { position: absolute; }
  .bg { left: 0; top: 0; width: 2000px; height: 1414px; display: block; }
  .namewrap {
    left: 290px;
    width: 1500px;
    top: 615px;
    height: 150px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .name {
    font-family: 'Script', 'Great Vibes', Georgia, cursive;
    font-size: 117px;
    line-height: 150px;
    color: #5e0f13;
    white-space: nowrap;
  }
  @media print {
    body { background: #fff; }
    .toolbar { display: none; }
    .stage { padding: 0; display: block; }
    .scaler { box-shadow: none; width: 297mm !important; height: 210mm !important; }
    .cert { transform: scale(.56126) !important; }
  }
</style>
</head>
<body>
<?php if ($record === null): ?>
  <div class="toolbar">
    <p>That certificate ID could not be found.</p>
    <a href="index.php">Return to registration</a>
  </div>
<?php else: ?>
  <div class="toolbar">
    <button type="button" id="printBtn">&#11015; Download / Print as PDF</button>
    <small>In the print window choose &ldquo;Save as PDF&rdquo;, paper A4, landscape, margins &ldquo;None&rdquo;.</small>
  </div>
  <div class="stage">
    <div class="scaler" id="scaler">
      <div class="cert" id="cert">
        <img class="bg" src="<?= e($bgUrl) ?>" alt="Certificate of Participation">
        <div class="namewrap"><div class="name" id="name"><?= e($recipientName) ?></div></div>
      </div>
    </div>
  </div>
  <script>
  (function () {
    var W = 2000, H = 1414;
    var cert = document.getElementById('cert');
    var box = document.getElementById('scaler');
    var printBtn = document.getElementById('printBtn');

    if (printBtn) {
      printBtn.addEventListener('click', function () {
        window.print();
      });
    }

    function fit() {
      var n = document.getElementById('name');
      if (!n || !cert || !box) return;
      var size = 117;
      n.style.fontSize = size + 'px';
      while (n.scrollWidth > 1400 && size > 50) {
        size -= 4;
        n.style.fontSize = size + 'px';
      }
      var s = Math.min((window.innerWidth - 24) / W, 0.72);
      cert.style.transform = 'scale(' + s + ')';
      box.style.width = (W * s) + 'px';
      box.style.height = (H * s) + 'px';
    }

    window.addEventListener('resize', fit);
    window.addEventListener('beforeprint', function () { cert.style.transform = ''; });
    window.addEventListener('afterprint', fit);
    fit();
    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(fit);
    }
  })();
  </script>
<?php endif; ?>
</body>
</html>