<?php
require_once __DIR__.'/includes/functions.php'; if($_SERVER['REQUEST_METHOD']!=='POST') redirect('properties.php'); verify_csrf();
$property=(int)($_POST['property_id']??0);$name=trim($_POST['name']??'');$email=trim($_POST['email']??'');$phone=trim($_POST['phone']??'');$message=trim($_POST['message']??'');
if(!$property||!$name||!filter_var($email,FILTER_VALIDATE_EMAIL)||!$phone||!$message){flash('error','Please fill all required fields correctly.');redirect('property-details.php?slug='.urlencode($_POST['slug']??''));}
$st=db()->prepare("SELECT agent_id,slug FROM properties WHERE id=? AND status='active'");$st->execute([$property]);$p=$st->fetch();if(!$p) exit('Invalid property.');
db()->prepare("INSERT INTO inquiries(user_id,property_id,name,email,phone,message,status,agent_id) VALUES(?,?,?,?,?,?,?,?)")->execute([user()['id']??null,$property,$name,$email,$phone,$message,'new',$p['agent_id']]);
flash('success','Inquiry submitted successfully. Our team will contact you shortly.');redirect('property-details.php?slug='.urlencode($p['slug']));
