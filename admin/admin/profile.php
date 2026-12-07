<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Profile'; $active = 'profile';
$me = db_one('SELECT id,username,password_hash FROM admin_users WHERE id=?', [(int)($_SESSION['admin_id'] ?? 0)]);
if (!$me) { do_logout(); redirect('login.php'); }

if (is_post()) {
    csrf_check();
    $user = post('username'); $cur = $_POST['current'] ?? ''; $new = $_POST['new'] ?? ''; $rep = $_POST['repeat'] ?? '';
    if (!password_verify($cur, $me['password_hash'])) flash('error', 'Current password is incorrect.');
    elseif (strlen($user) < 3 || strlen($user) > 60) flash('error', 'Username must be 3–60 characters.');
    elseif ($new !== '' && strlen($new) < 8) flash('error', 'New password must be at least 8 characters.');
    elseif ($new !== $rep) flash('error', 'New passwords do not match.');
    elseif (db_val('SELECT id FROM admin_users WHERE username=? AND id<>?', [$user, $me['id']])) flash('error', 'That username is already taken.');
    else {
        $hash = $new !== '' ? password_hash($new, PASSWORD_DEFAULT) : $me['password_hash'];
        db_exec('UPDATE admin_users SET username=?, password_hash=? WHERE id=?', [$user, $hash, $me['id']]);
        $_SESSION['admin_user'] = $user;
        flash('success', 'Login details updated.');
    }
    redirect('profile.php');
}
include __DIR__ . '/includes/header.php';
?>
<div class="card" style="max-width:560px">
  <h2>Login details</h2>
  <form method="post" autocomplete="off">
    <?= csrf_field() ?>
    <div class="form-grid">
      <div class="full"><label>Username</label><input type="text" name="username" value="<?= e($me['username']) ?>" required></div>
      <div class="full"><label>Current password</label><input type="password" name="current" required></div>
      <div><label>New password <small>(leave blank to keep)</small></label><input type="password" name="new"></div>
      <div><label>Repeat new password</label><input type="password" name="repeat"></div>
    </div>
    <div class="form-foot"><button class="btn"><i class="bi bi-check2"></i> Save changes</button></div>
  </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
