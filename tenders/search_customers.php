<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');
$q=$_GET['q']??'';
if(!is_string($q)||mb_strlen($q)>100){http_response_code(400);echo json_encode(['error'=>'Некорректный поисковый запрос']);exit;}
$q=trim($q);if(mb_strlen($q)<2){echo '[]';exit;}
$stmt=$pdo->prepare('SELECT id,inn,polnoe_naimenovanie AS name FROM customers WHERE archived_at IS NULL AND (inn LIKE ? OR polnoe_naimenovanie LIKE ?) ORDER BY polnoe_naimenovanie LIMIT 20');
$stmt->execute(['%'.$q.'%','%'.$q.'%']);
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC),JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
