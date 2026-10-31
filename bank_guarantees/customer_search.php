<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');
$query = $_GET['query'] ?? ''; $type = $_GET['type'] ?? '';
if (!is_string($query) || !is_string($type) || mb_strlen($query) > 100) { http_response_code(400); echo json_encode(['error'=>'Некорректный поисковый запрос']); exit; }
$query=trim($query);
if(mb_strlen($query)<2){echo '[]';exit;}
if($type==='customer'){
 $stmt=$pdo->prepare('SELECT id,inn,polnoe_naimenovanie FROM customers WHERE archived_at IS NULL AND (inn LIKE ? OR polnoe_naimenovanie LIKE ?) ORDER BY polnoe_naimenovanie LIMIT 20');$stmt->execute(['%'.$query.'%','%'.$query.'%']);
}elseif($type==='tender'){
 $customer=filter_var($_GET['customer_id']??0,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
 if(!$customer){echo '[]';exit;}
 $stmt=$pdo->prepare('SELECT id,nomer_procedury FROM tenders WHERE archived_at IS NULL AND nomer_procedury LIKE ? AND customers_id=? ORDER BY id DESC LIMIT 20');$stmt->execute(['%'.$query.'%',$customer]);
}else{http_response_code(400);echo json_encode(['error'=>'Неизвестный тип поиска']);exit;}
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC),JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
