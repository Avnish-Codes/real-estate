<?php
require_once __DIR__.'/../config/database.php';
$adminEmail='admin@example.com';$adminPassword='Admin@12345';
db()->prepare("INSERT INTO admins(name,email,password,role,status) VALUES(?,?,?,?,?) ON DUPLICATE KEY UPDATE email=email")->execute(['Super Admin',$adminEmail,password_hash($adminPassword,PASSWORD_DEFAULT),'admin','active']);
$agent=db()->prepare("INSERT INTO agents(name,email,phone,designation,experience,bio,status) VALUES(?,?,?,?,?,?,?)");$agent->execute(['Rahul Mehta','rahul@example.com','+91 90000 00001','Senior Property Consultant','8 years','Residential specialist.','active']);$agentId=(int)db()->lastInsertId();
$prop=db()->prepare("INSERT INTO properties(title,slug,property_type,listing_type,price,city,location,address,bedrooms,bathrooms,balconies,area,floor,total_floors,furnishing,parking,property_age,possession_status,description,featured,status,agent_id) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
$prop->execute(['Modern 2 BHK Apartment','modern-2-bhk-apartment','Apartment','sale',12500000,'Mumbai','Andheri West','Andheri West, Mumbai',2,2,1,1050,8,20,'Fully Furnished',1,'3 years','Ready to Move','A bright, well-connected apartment with modern finishes and excellent amenities.',1,'active',$agentId]);
echo "Seed complete.\nAdmin email: $adminEmail\nAdmin password: $adminPassword\n";
