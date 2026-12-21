<?php
require_once __DIR__.'/includes/functions.php';header('Content-Type: application/json');
if(!user()){echo json_encode(['login'=>true]);exit;} verify_csrf();$pid=(int)($_POST['property_id']??0);
$s=db()->prepare("SELECT id FROM favorites WHERE user_id=? AND property_id=?");$s->execute([user()['id'],$pid]);$id=$s->fetchColumn();
if($id){db()->prepare("DELETE FROM favorites WHERE id=?")->execute([$id]);echo json_encode(['ok'=>true,'favorited'=>false]);}
else{db()->prepare("INSERT IGNORE INTO favorites(user_id,property_id) VALUES(?,?)")->execute([user()['id'],$pid]);echo json_encode(['ok'=>true,'favorited'=>true]);}
