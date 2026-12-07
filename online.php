<?php
header('Content-Type: application/json');
$f = __DIR__.'/online.json';
$ttl = 60;
$id = preg_replace('/[^a-z0-9]/i','', $_GET['id'] ?? '');
$now = time();
$fp = fopen($f,'c+');
flock($fp, LOCK_EX);
$d = json_decode(stream_get_contents($fp), true) ?: [];
if ($id) $d[$id] = $now;
foreach ($d as $k=>$t) if ($now-$t > $ttl) unset($d[$k]);
ftruncate($fp,0); rewind($fp);
fwrite($fp, json_encode($d));
flock($fp, LOCK_UN); fclose($fp);
echo json_encode(['online'=>count($d)]);