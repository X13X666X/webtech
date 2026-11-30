<?php
require_once 'functions.php';require_login();$u=$_SESSION['user'];page_header('Профіль користувача');?><div class="card"><p><b>Ім’я:</b> <?=h($u['first_name'])?></p><p><b>Прізвище:</b> <?=h($u['last_name'])?></p><p><b>Email:</b> <?=h($u['email'])?></p><p><b>Роль:</b> <?=h($u['role'])?></p><a class="btn" href="comments.php">Мої коментарі / коментарі сайту</a></div><?php page_footer();?>
