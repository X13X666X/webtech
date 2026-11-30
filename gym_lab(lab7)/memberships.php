<?php
require_once 'functions.php';
$rows=$conn->query('SELECT membership_type_id,name,duration_days,price FROM membership_types ORDER BY price');
page_header('Абонементи');?><div class="card"><p>Доступні типи абонементів спортзалу.</p><?php if(is_admin()):?><a class="btn" href="admin.php#memberships">Керування абонементами</a><?php endif;?></div><table><tr><th>Назва</th><th>Тривалість, днів</th><th>Ціна, грн</th></tr><?php while($r=$rows->fetch_assoc()):?><tr><td><?=h($r['name'])?></td><td><?=$r['duration_days']?></td><td><?=number_format((float)$r['price'],2,',',' ')?></td></tr><?php endwhile;?></table>

