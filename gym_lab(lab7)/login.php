<?php
require_once 'functions.php';
if(is_logged_in()) {
    header('Location: profile.php');
    exit;
}
$error='';
$email=trim($_POST['email'] ?? '');
if($_SERVER['REQUEST_METHOD']==='POST') {
    $pass=$_POST['password'] ?? '';
    $st=$conn->prepare('SELECT user_id,first_name,last_name,email,password_hash,role FROM users WHERE email=?');
    $st->bind_param('s',$email);
    $st->execute();
    $u=$st->get_result()->fetch_assoc();
    if($u&&password_verify($pass,$u['password_hash'])) {
        session_regenerate_id(true);
        unset($u['password_hash']);
        $_SESSION['user']=$u;
        flash('Ви успішно увійшли.');
        header('Location: index.php');
        exit;
    }
else {
        $error='Неправильний email або пароль.';
    }
}

page_header('Вхід');
?>
<form class="card" method="post">
    <label>Email</label>
    <input type="email" name="email" value="<?=h($email)?>" required>
    <label>Пароль</label>
    <input type="password" name="password" required>
    <?php if($error): ?>
        <p class="field-error"><?=h($error)?></p>
    <?php endif; ?>
    <button>Увійти</button>
</form>
<?php
