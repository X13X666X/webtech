<?php
require_once 'functions.php';
 require_admin();

$id=(int)($_POST['visit_id']??0);
if($id>0) {
    $st=$conn->prepare('DELETE FROM visits WHERE visit_id=?');
    $st->bind_param('i',$id);
    $st->execute();
    flash('Запис видалено.');
}
header('Location: index.php');
exit;

