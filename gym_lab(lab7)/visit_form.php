<?php
require_once 'functions.php';
 require_admin();

$errors=[];
$id=(int)($_POST['visit_id']??$_GET['id']??0);
$client_id=$_POST['client_id']??'';
$membership_id=$_POST['membership_id']??'';
$visit_date=$_POST['visit_date']??'';
$duration=$_POST['duration']??'';

if($_SERVER['REQUEST_METHOD']==='GET' && $id) {
    $st=$conn->prepare('SELECT * FROM visits WHERE visit_id=?');
    $st->bind_param('i',$id);
    $st->execute();
    $r=$st->get_result()->fetch_assoc();
    if(!$r) {
        http_response_code(404);
        exit('Відвідування не знайдено');
    }
$client_id=(string)$r['client_id'];
    $membership_id=(string)$r['client_membership_id'];
    $visit_date=date('Y-m-d\TH:i',strtotime($r['visit_date']));
    $duration=(string)$r['duration_minutes'];
}

if($_SERVER['REQUEST_METHOD']==='POST') {
    
 if(!ctype_digit((string)$client_id)||(int)$client_id<1) {
        $errors['client_id']='Оберіть клієнта.';
    }
else {
        $q=$conn->prepare('SELECT client_id FROM clients WHERE client_id=?');
        $q->bind_param('i',$client_id);
        $q->execute();
        if(!$q->get_result()->num_rows)$errors['client_id']='Такого клієнта не існує.';
    }

 if(!ctype_digit((string)$membership_id)||(int)$membership_id<1) {
        $errors['membership_id']='Оберіть абонемент.';
    }
else {
        $q=$conn->prepare('SELECT client_id FROM client_memberships WHERE client_membership_id=?');
        $q->bind_param('i',$membership_id);
        $q->execute();
        $mr=$q->get_result()->fetch_assoc();
        if(!$mr)$errors['membership_id']='Абонемент не знайдено.';
        elseif((int)$mr['client_id']!==(int)$client_id)$errors['membership_id']='Цей абонемент належить іншому клієнту.';
    }

 $dt=DateTime::createFromFormat('Y-m-d\TH:i',$visit_date);
    if(!$dt||$dt->format('Y-m-d\TH:i')!==$visit_date)$errors['visit_date']='Вкажіть коректну дату та час.';
    
 if(filter_var($duration,FILTER_VALIDATE_INT)===false||(int)$duration<1||(int)$duration>1440)$errors['duration']='Тривалість має бути від 1 до 1440 хвилин.';
    
 if(!$errors) {
        $sqlDate=str_replace('T',' ',$visit_date).':00';
        if($id) {
            $st=$conn->prepare('UPDATE visits SET client_id=?,client_membership_id=?,visit_date=?,duration_minutes=? WHERE visit_id=?');
            $st->bind_param('iisii',$client_id,$membership_id,$sqlDate,$duration,$id);
        }
else {
            $st=$conn->prepare('INSERT INTO visits(client_id,client_membership_id,visit_date,duration_minutes) VALUES(?,?,?,?)');
            $st->bind_param('iisi',$client_id,$membership_id,$sqlDate,$duration);
        }
if($st->execute()) {
            flash($id?'Відвідування оновлено.':'Відвідування додано.');
            header('Location: index.php');
            exit;
        }
else {
            $errors['general']='Помилка збереження: '.$st->error;
        }
    }
}

$clients=$conn->query('SELECT client_id,first_name,last_name FROM clients ORDER BY last_name');
$members=$conn->query('SELECT cm.client_membership_id,cm.client_id,mt.name,c.first_name,c.last_name FROM client_memberships cm JOIN membership_types mt ON mt.membership_type_id=cm.membership_type_id JOIN clients c ON c.client_id=cm.client_id ORDER BY c.last_name');

page_header($id?'Редагування відвідування':'Додавання відвідування');?>
<form class="card" method="post"><input type="hidden" name="visit_id" value="<?=$id?>"><?php if(isset($errors['general'])):?><p class="field-error"><?=h($errors['general'])?></p><?php endif;?>
<label>Клієнт</label><select name="client_id" class="<?=isset($errors['client_id'])?'invalid':''?>"><option value="">Оберіть клієнта</option><?php while($c=$clients->fetch_assoc()):?><option value="<?=$c['client_id']?>" <?=(string)$client_id===(string)$c['client_id']?'selected':''?>><?=h($c['first_name'].' '.$c['last_name'])?></option><?php endwhile;?></select><?php if(isset($errors['client_id'])):?><div class="field-error"><?=h($errors['client_id'])?></div><?php endif;?>
<label>Абонемент клієнта</label><select name="membership_id" class="<?=isset($errors['membership_id'])?'invalid':''?>"><option value="">Оберіть абонемент</option><?php while($m=$members->fetch_assoc()):?><option value="<?=$m['client_membership_id']?>" <?=(string)$membership_id===(string)$m['client_membership_id']?'selected':''?>><?=h($m['first_name'].' '.$m['last_name'].' — '.$m['name'])?></option><?php endwhile;?></select><?php if(isset($errors['membership_id'])):?><div class="field-error"><?=h($errors['membership_id'])?></div><?php endif;?>
<label>Дата та час</label><input type="datetime-local" name="visit_date" value="<?=h($visit_date)?>" class="<?=isset($errors['visit_date'])?'invalid':''?>"><?php if(isset($errors['visit_date'])):?><div class="field-error"><?=h($errors['visit_date'])?></div><?php endif;?>
<label>Тривалість, хвилин</label><input type="number" name="duration" min="1" max="1440" value="<?=h($duration)?>" class="<?=isset($errors['duration'])?'invalid':''?>"><?php if(isset($errors['duration'])):?><div class="field-error"><?=h($errors['duration'])?></div><?php endif;?>
<button>Зберегти</button><a class="btn btn-secondary" href="index.php">Назад</a></form><?php

