<?php
declare(strict_types=1);
require_once __DIR__ . '/includes_storage.php';

$sessionKey = normalize_session($_POST['s'] ?? ($_GET['s'] ?? 'morning'));
$sessionMeta = SESSIONS[$sessionKey];
$cookieName = 'nvc_cert_' . $sessionKey;

$knownRecord = null;
if (!empty($_COOKIE[$cookieName])) {
    $knownRecord = find_registration_by_id((string) $_COOKIE[$cookieName]);
}

$error = '';
$submittedName = '';
$submittedCourse = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $honeypot = trim((string) ($_POST['website'] ?? ''));
    if ($honeypot !== '') {
        header('Location: register.php?s=' . urlencode($sessionKey));
        exit;
    }

    $submittedName = preg_replace('/\s+/', ' ', trim((string) ($_POST['name'] ?? '')));
    $submittedCourse = trim((string) ($_POST['course'] ?? ''));

    if ($submittedName === '' || mb_strlen($submittedName) < 2) {
        $error = 'Please enter your full name.';
    } elseif (mb_strlen($submittedName) > 80) {
        $error = 'Full name must be 80 characters or fewer.';
    } elseif (!in_array($submittedCourse, COURSES, true)) {
        $error = 'Please select a valid course.';
    } else {
        $existing = find_existing_registration($submittedName, $submittedCourse, $sessionKey);
        if ($existing !== null) {
            $record = $existing;
        } else {
            $id = substr(hash('sha256', $sessionKey . '|' . $submittedName . '|' . $submittedCourse . '|' . uniqid('', true)), 0, 12);
            $record = [
                'id'         => $id,
                'name'       => $submittedName,
                'course'     => $submittedCourse,
                'session'    => $sessionKey,
                'created_at' => gmdate('c'),
            ];
            if (!save_registration($record)) {
                $error = 'Could not save your registration right now. Please try again.';
                $record = null;
            }
        }

        if ($record !== null) {
            setcookie($cookieName, $record['id'], [
                'expires'  => time() + (86400 * 90),
                'path'     => '/',
                'samesite' => 'Lax',
            ]);
            header('Location: certificate.php?id=' . urlencode($record['id']));
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register - Seminar on Risk Management: Food Safety and Cyber Hygiene 101</title>
<link rel="stylesheet" href="assets/theme.css">
<style>
  .card { max-width:440px; width:calc(100% - 28px); margin:-46px auto 28px; padding:30px 26px 28px; }
  select { width:100%; padding:12px 14px; font-size:17px; font-family:inherit; border:1.5px solid var(--line); border-radius:10px; background:#fff; color:var(--ink); }
</style>
</head>
<body>
<header class="site-header">
  <div class="inner">
    <div class="brand">
      <img src="assets/seal.png" alt="Northwestern Visayan Colleges seal">
      <div class="school">Northwestern Visayan Colleges</div>
      <div class="college">College of Tourism and Hospitality Management</div>
    </div>
    <div class="ornament"><i></i></div>
    <div class="event">Seminar on Risk Management: Food Safety and Cyber Hygiene 101</div>
    <div class="when">November 17, 2026 &middot; NVC - CSQ Gymnasium, Northwestern Visayan Colleges</div>
  </div>
  <div class="gold-edge"></div>
</header>

<main class="card gold-top">
  <h2 class="title">Get your certificate</h2>
  <p class="hint" style="margin-top:-6px"><b><?= e($sessionMeta['label']) ?></b></p>
  <p class="hint">Fill in your details. Your name will appear on your certificate.</p>

  <?php if ($knownRecord !== null): ?>
    <div class="known">
      You already registered as <b><?= e((string) $knownRecord['name']) ?></b>.
      <a href="certificate.php?id=<?= e((string) $knownRecord['id']) ?>">View my certificate &rarr;</a>
    </div>
  <?php endif; ?>

  <?php if ($error !== ''): ?>
    <div class="error"><?= e($error) ?></div>
  <?php endif; ?>

  <form method="post" autocomplete="on">
    <input type="hidden" name="s" value="<?= e($sessionKey) ?>">
    <label for="name">Full name</label>
    <input
      type="text"
      id="name"
      name="name"
      value="<?= e($submittedName) ?>"
      placeholder="e.g. Juan Dela Cruz"
      required
      maxlength="80"
      autocomplete="name"
    >

    <label for="course">Course</label>
    <select id="course" name="course" aria-label="Course" required>
      <option value="" disabled <?= $submittedCourse === '' ? 'selected' : '' ?>>Select your course</option>
      <?php foreach (COURSES as $courseOption): ?>
        <option value="<?= e($courseOption) ?>" <?= $submittedCourse === $courseOption ? 'selected' : '' ?>>
          <?= e($courseOption) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <div class="hp" aria-hidden="true">
      <input type="text" name="website" tabindex="-1" autocomplete="off">
    </div>

    <button type="submit" class="submit">Submit &amp; view certificate</button>
  </form>
</main>

<div class="footer">Northwestern Visayan Colleges &middot; College of Tourism and Hospitality Management</div>
</body>
</html>