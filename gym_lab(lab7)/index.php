<?php
require_once 'functions.php';

$client=trim($_GET['client']??'');
 $membership=(int)($_GET['membership']??0);
 $from=$_GET['date_from']??'';
 $to=$_GET['date_to']??'';
 $min=$_GET['duration_min']??'';
 $max=$_GET['duration_max']??'';

$allowed=['date'=>'v.visit_date','client'=>'c.last_name','membership'=>'mt.name','duration'=>'v.duration_minutes'];

$s1=$_GET['sort1']??'date';
 $s2=$_GET['sort2']??'client';
 $d1=strtoupper($_GET['dir1']??'DESC');
 $d2=strtoupper($_GET['dir2']??'ASC');

if(!isset($allowed[$s1]))$s1='date';
 if(!isset($allowed[$s2]))$s2='client';
 if(!in_array($d1,['ASC','DESC'],true))$d1='DESC';
 if(!in_array($d2,['ASC','DESC'],true))$d2='ASC';

$sql="SELECT v.visit_id,v.visit_date,v.duration_minutes,c.first_name,c.last_name,mt.name AS membership_name FROM visits v JOIN clients c ON c.client_id=v.client_id JOIN client_memberships cm ON cm.client_membership_id=v.client_membership_id JOIN membership_types mt ON mt.membership_type_id=cm.membership_type_id WHERE 1=1";

$params=[];
$types='';
 if($client!=='') {
    $sql.=" AND CONCAT(c.first_name,' ',c.last_name) LIKE ?";
    $params[]="%$client%";
    $types.='s';
}
 if($membership>0) {
    $sql.=' AND cm.membership_type_id=?';
    $params[]=$membership;
    $types.='i';
}

if($from!=='' && DateTime::createFromFormat('Y-m-d',$from)) {
    $sql.=' AND v.visit_date >= ?';
    $params[]=$from.' 00:00:00';
    $types.='s';
}
 if($to!=='' && DateTime::createFromFormat('Y-m-d',$to)) {
    $sql.=' AND v.visit_date < DATE_ADD(?, INTERVAL 1 DAY)';
    $params[]=$to;
    $types.='s';
}

if($min!=='' && filter_var($min,FILTER_VALIDATE_INT)!==false) {
    $sql.=' AND v.duration_minutes>=?';
    $params[]=(int)$min;
    $types.='i';
}
 if($max!=='' && filter_var($max,FILTER_VALIDATE_INT)!==false) {
    $sql.=' AND v.duration_minutes<=?';
    $params[]=(int)$max;
    $types.='i';
}

$sql.=' ORDER BY '.$allowed[$s1].' '.$d1.', '.$allowed[$s2].' '.$d2;

$stmt=$conn->prepare($sql);
 if($types!=='')$stmt->bind_param($types,...$params);
 $stmt->execute();
 $visits=$stmt->get_result();

$memberships=$conn->query('SELECT membership_type_id,name FROM membership_types ORDER BY name');

page_header('Відвідування спортзалу');?>
<div class="card"><p>Облік відвідувань клієнтів із фільтруванням, сортуванням, додаванням і редагуванням.</p><?php if(is_admin()):?><a class="btn" href="visit_form.php">Додати відвідування</a><?php endif;?></div>
<form class="card" method="get"><h2>Фільтрування</h2><div class="filters"><div><label>Клієнт</label><input name="client" value="<?=h($client)?>" placeholder="Ім'я або прізвище"></div><div><label>Тип абонемента</label><select name="membership"><option value="0">Усі</option><?php while($m=$memberships->fetch_assoc()):?><option value="<?=$m['membership_type_id']?>" <?=$membership===(int)$m['membership_type_id']?'selected':''?>><?=h($m['name'])?></option><?php endwhile;?></select></div><div><label>Дата від</label><input type="date" name="date_from" value="<?=h($from)?>"></div><div><label>Дата до</label><input type="date" name="date_to" value="<?=h($to)?>"></div><div><label>Тривалість від, хв</label><input type="number" min="0" name="duration_min" value="<?=h($min)?>"></div><div><label>Тривалість до, хв</label><input type="number" min="0" name="duration_max" value="<?=h($max)?>"></div></div><h3>Сортування</h3><div class="filters"><div><label>Перше поле</label><select name="sort1"><?php foreach($allowed as $k=>$v):?><option value="<?=$k?>" <?=$s1===$k?'selected':''?>><?=h(['date'=>'Дата','client'=>'Клієнт','membership'=>'Абонемент','duration'=>'Тривалість'][$k])?></option><?php endforeach;?></select></div><div><label>Напрямок</label><select name="dir1"><option value="ASC" <?=$d1==='ASC'?'selected':''?>>За зростанням</option><option value="DESC" <?=$d1==='DESC'?'selected':''?>>За спаданням</option></select></div><div><label>Друге поле</label><select name="sort2"><?php foreach($allowed as $k=>$v):?><option value="<?=$k?>" <?=$s2===$k?'selected':''?>><?=h(['date'=>'Дата','client'=>'Клієнт','membership'=>'Абонемент','duration'=>'Тривалість'][$k])?></option><?php endforeach;?></select></div><div><label>Напрямок</label><select name="dir2"><option value="ASC" <?=$d2==='ASC'?'selected':''?>>За зростанням</option><option value="DESC" <?=$d2==='DESC'?'selected':''?>>За спаданням</option></select></div></div><button>Застосувати</button><a class="btn btn-secondary" href="index.php">Скинути</a></form>
<table><tr><th>ID</th><th>Клієнт</th><th>Абонемент</th><th>Дата і час</th><th>Тривалість</th><?php if(is_admin()):?><th>Дії</th><?php endif;?></tr><?php if($visits->num_rows): while($r=$visits->fetch_assoc()):?><tr><td><?=$r['visit_id']?></td><td><?=h($r['first_name'].' '.$r['last_name'])?></td><td><?=h($r['membership_name'])?></td><td><?=h($r['visit_date'])?></td><td><?=$r['duration_minutes']?> хв</td><?php if(is_admin()):?><td class="actions"><a class="btn" href="visit_form.php?id=<?=$r['visit_id']?>">Редагувати</a><form class="inline" method="post" action="delete_visit.php" onsubmit="return confirm('Видалити запис?')"><input type="hidden" name="visit_id" value="<?=$r['visit_id']?>"><button class="btn-danger">Видалити</button></form></td><?php endif;?></tr><?php endwhile;
 else:?><tr><td colspan="6">Записів не знайдено</td></tr><?php endif;?></table>
<?php

