<?php
require_once 'functions.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['delete_comment'])) {
    require_admin();
    $id=(int)$_POST['comment_id'];
    $st=$conn->prepare('DELETE FROM comments WHERE comment_id=?');
    $st->bind_param('i',$id);
    $st->execute();
    flash('Коментар видалено.');
    header('Location: comments.php');
    exit;
}

if($_SERVER['REQUEST_METHOD']==='POST') {
    require_login();
    $body=trim($_POST['body']??'');
    if(mb_strlen($body)<2||mb_strlen($body)>2000) {
        $error='Коментар має містити від 2 до 2000 символів.';
    }
else {
        $uid=(int)$_SESSION['user']['user_id'];
        $st=$conn->prepare('INSERT INTO comments(user_id,body) VALUES(?,?)');
        $st->bind_param('is',$uid,$body);
        $st->execute();
        flash('Коментар додано.');
        header('Location: comments.php');
        exit;
    }
}

$rows=$conn->query('SELECT c.comment_id,c.body,c.created_at,u.first_name,u.last_name FROM comments c JOIN users u ON u.user_id=c.user_id ORDER BY c.created_at DESC');
page_header('Коментарі');?><?php if(is_logged_in()):?><form class="card" method="post"><label>Залишити коментар</label><textarea name="body" required maxlength="2000"></textarea><?php if($error):?><p class="field-error"><?=h($error)?></p><?php endif;?><button>Опублікувати</button></form><?php else:?><div class="card">Щоб залишити коментар, <a href="login.php">увійдіть</a> або <a href="register.php">зареєструйтеся</a>.</div><?php endif;?><?php while($r=$rows->fetch_assoc()):?><article class="card"><b><?=h($r['first_name'].' '.$r['last_name'])?></b> <span class="muted">· <?=h($r['created_at'])?></span><p><?=nl2br(h($r['body']))?></p><?php if(is_admin()):?><form method="post" onsubmit="return confirm('Видалити коментар?')"><input type="hidden" name="comment_id" value="<?=$r['comment_id']?>"><button class="btn-danger" name="delete_comment">Видалити</button></form><?php endif;?></article><?php endwhile;?>

