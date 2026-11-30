<?php
require_once 'functions.php';
$rows=$conn->query('SELECT trainer_id,first_name,last_name,specialization,phone FROM trainers ORDER BY last_name');
page_header('Тренери');?><div class="grid"><?php while($r=$rows->fetch_assoc()):?><section class="card"><h2><?=h($r['first_name'].' '.$r['last_name'])?></h2><p><?=h($r['specialization'])?></p><p class="muted">Телефон: <?=h($r['phone']??'не вказано')?></p></section><?php endwhile;?></div>

