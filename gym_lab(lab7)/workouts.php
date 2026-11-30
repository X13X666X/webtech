<?php
require_once 'functions.php';
$rows=$conn->query('SELECT w.workout_id,w.workout_date,w.duration_minutes,w.max_participants,t.first_name,t.last_name,wt.name AS type_name,COUNT(wp.workout_participant_id) AS participants FROM workouts w JOIN trainers t ON t.trainer_id=w.trainer_id JOIN workout_types wt ON wt.workout_type_id=w.workout_type_id LEFT JOIN workout_participants wp ON wp.workout_id=w.workout_id GROUP BY w.workout_id ORDER BY w.workout_date');
page_header('Тренування');?><table><tr><th>Тип</th><th>Тренер</th><th>Дата</th><th>Тривалість</th><th>Учасники</th></tr><?php while($r=$rows->fetch_assoc()):?><tr><td><?=h($r['type_name'])?></td><td><?=h($r['first_name'].' '.$r['last_name'])?></td><td><?=h($r['workout_date'])?></td><td><?=$r['duration_minutes']?> хв</td><td><?=$r['participants']?> / <?=$r['max_participants']?></td></tr><?php endwhile;?></table>

