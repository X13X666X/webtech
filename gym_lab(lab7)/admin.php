<?php
require_once 'functions.php';
require_admin();
$errors=[];

if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['save_membership'])) {
    $id=(int)($_POST['membership_type_id']??0);
    $name=trim($_POST['name']??'');
    $days=(int)($_POST['duration_days']??0);
    $price=(float)($_POST['price']??-1);
    if($name===''||$days<1||$price<0)$errors[]='Перевірте назву, тривалість і ціну.';
    else {
        if($id) {
            $st=$conn->prepare('UPDATE membership_types SET name=?,duration_days=?,price=? WHERE membership_type_id=?');
            $st->bind_param('sidi',$name,$days,$price,$id);
        }
else {
            $st=$conn->prepare('INSERT INTO membership_types(name,duration_days,price) VALUES(?,?,?)');
            $st->bind_param('sid',$name,$days,$price);
        }
$st->execute();
        flash('Тип абонемента збережено.');
        header('Location: admin.php#memberships');
        exit;
    }
}

if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['delete_membership'])) {
    $id=(int)$_POST['membership_type_id'];
    $st=$conn->prepare('DELETE FROM membership_types WHERE membership_type_id=?');
    $st->bind_param('i',$id);
    if(!$st->execute())$errors[]='Не вдалося видалити: тип може використовуватися абонементами клієнтів.';
    else {
        flash('Тип абонемента видалено.');
        header('Location: admin.php#memberships');
        exit;
    }
}

$edit=null;
if(isset($_GET['edit_membership'])) {
    $id=(int)$_GET['edit_membership'];
    $st=$conn->prepare('SELECT * FROM membership_types WHERE membership_type_id=?');
    $st->bind_param('i',$id);
    $st->execute();
    $edit=$st->get_result()->fetch_assoc();
}
$members=$conn->query('SELECT * FROM membership_types ORDER BY membership_type_id');
$users=$conn->query('SELECT user_id,first_name,last_name,email,role,created_at FROM users ORDER BY user_id');

page_header('Адміністративна панель');?><div class="card"><h2>Користувачі та ролі</h2><p>Нові облікові записи реєструються з роллю user. Щоб призначити адміністратора, змініть роль через phpMyAdmin.</p><table><tr><th>Користувач</th><th>Email</th><th>Роль</th><th>Створено</th></tr><?php while($u=$users->fetch_assoc()):?><tr><td><?=h($u['first_name'].' '.$u['last_name'])?></td><td><?=h($u['email'])?></td><td><?=h($u['role'])?></td><td><?=h($u['created_at'])?></td></tr><?php endwhile;?></table></div>
<section class="card" id="memberships"><h2><?= $edit?'Редагувати':'Додати'?> тип абонемента</h2><?php foreach($errors as $e):?><p class="field-error"><?=h($e)?></p><?php endforeach;?><form method="post"><input type="hidden" name="membership_type_id" value="<?=h($edit['membership_type_id']??0)?>"><label>Назва</label><input name="name" required value="<?=h($edit['name']??'')?>"><label>Тривалість, днів</label><input type="number" name="duration_days" min="1" required value="<?=h($edit['duration_days']??30)?>"><label>Ціна, грн</label><input type="number" name="price" min="0" step="0.01" required value="<?=h($edit['price']??0)?>"><button name="save_membership">Зберегти</button></form><h2>Наявні типи абонементів</h2><table><tr><th>ID</th><th>Назва</th><th>Днів</th><th>Ціна</th><th>Дії</th></tr><?php while($m=$members->fetch_assoc()):?><tr><td><?=$m['membership_type_id']?></td><td><?=h($m['name'])?></td><td><?=$m['duration_days']?></td><td><?=$m['price']?></td><td><a class="btn" href="?edit_membership=<?=$m['membership_type_id']?>#memberships">Редагувати</a><form class="inline" method="post" onsubmit="return confirm('Видалити тип?')"><input type="hidden" name="membership_type_id" value="<?=$m['membership_type_id']?>"><button class="btn-danger" name="delete_membership">Видалити</button></form></td></tr><?php endwhile;?></table></section><?php page_footer();?>
