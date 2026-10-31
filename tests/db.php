<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/config.php';
require_once __DIR__.'/qa_guard.php';require_test_qa_environment((string)$dbName,(string)$dbHost);
$input=json_decode(stream_get_contents(STDIN),true,512,JSON_THROW_ON_ERROR);
$q=$pdo->prepare($input['sql']);$q->execute($input['params']??[]);
echo json_encode(['rows'=>$q->columnCount()?$q->fetchAll(PDO::FETCH_ASSOC):[],'changed'=>$q->rowCount(),'lastId'=>$pdo->lastInsertId()],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
