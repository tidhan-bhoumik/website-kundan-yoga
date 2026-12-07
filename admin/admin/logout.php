<?php
$PUBLIC_PAGE = true;
require __DIR__ . '/includes/bootstrap.php';
do_logout();
header('Location: ' . url('login.php'));
exit;
