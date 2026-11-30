<?php
require_once 'functions.php';
if(is_logged_in()) {
    header('Location: profile.php');
    exit;
}
$errors=[];
$first=trim($_POST['first_name']??'');
$last=trim($_POST['last_name']??'');
$email=trim($_POST['email']??'');

if($_SERVER['REQUEST_METHOD']==='POST') {
    $pass=$_POST['password']??'';
    if($first==='')$errors['first']='Вкажіть ім’я.';
    if($last==='')$errors['last']='Вкажіть прізвище.';
    if(!filter_var($email,FILTER_VALIDATE_EMAIL))$errors['email']='Вкажіть коректний email.';
    if(strlen($pass)<8)$errors['password']='Пароль має містити щонайменше 8 символів.';
    if(!$errors) {
        $hash=password_hash($pass,PASSWORD_DEFAULT);
        $st=$conn->prepare("INSERT INTO users(first_name,last_name,email,password_hash,role) VALUES(?,?,?,?,'user')");
        $st->bind_param('ssss',$first,$last,$email,$hash);
        if($st->execute()) {
            flash('Реєстрація успішна. Тепер увійдіть.');
            header('Location: login.php');
            exit;
        }
else {
            $errors['email']='Такий email уже зареєстрований.';
        }
    }
}

page_header('Реєстрація');?><form class="card" method="post"><label>Ім’я</label><input name="first_name" value="<?=h($first)?>" class="<?=isset($errors['first'])?'invalid':''?>"><?php if(isset($errors['first'])):?><div class="field-error"><?=h($errors['first'])?></div><?php endif;?><label>Прізвище</label><input name="last_name" value="<?=h($last)?>" class="<?=isset($errors['last'])?'invalid':''?>"><?php if(isset($errors['last'])):?><div class="field-error"><?=h($errors['last'])?></div><?php endif;?><label>Email</label><input type="email" name="email" value="<?=h($email)?>" class="<?=isset($errors['email'])?'invalid':''?>"><?php if(isset($errors['email'])):?><div class="field-error"><?=h($errors['email'])?></div><?php endif;?><label>Пароль (мінімум 8 символів)</label><input type="password" name="password" required><?php if(isset($errors['password'])):?><div class="field-error"><?=h($errors['password'])?></div><?php endif;?><button>Зареєструватися</button></form>

page_footer();
