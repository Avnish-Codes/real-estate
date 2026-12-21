<?php
require_once __DIR__.'/includes/functions.php';
require_login();
if($_SERVER['REQUEST_METHOD']!=='POST') redirect('properties.php');
verify_csrf();
$pid=(int)($_POST['property_id']??0); $date=$_POST['visit_date']??''; $time=$_POST['visit_time']??'';
$name=trim($_POST['name']??user()['name']); $email=trim($_POST['email']??user()['email']); $phone=trim($_POST['phone']??'');
$msg=trim($_POST['message']??'');
if(!$pid||!$date||!$time||!$name||!filter_var($email,FILTER_VALIDATE_EMAIL)||!$phone){flash('error','Please complete all visit details.');redirect($_SERVER['HTTP_REFERER']??'properties.php');}
$st=db()->prepare("SELECT agent_id,slug FROM properties WHERE id=? AND status='active'");$st->execute([$pid]);$prop=$st->fetch();
if(!$prop) exit('Invalid property.');
db()->prepare("INSERT INTO property_visits(user_id,property_id,name,email,phone,visit_date,visit_time,message,status,agent_id) VALUES(?,?,?,?,?,?,?,?,?,?)")
->execute([user()['id'],$pid,$name,$email,$phone,$date,$time,$msg,'pending',$prop['agent_id']]);
flash('success','Visit request submitted successfully.');
redirect('property-details.php?slug='.urlencode($prop['slug']));
