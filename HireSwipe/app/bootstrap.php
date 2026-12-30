<?php
declare(strict_types=1);
$config = require __DIR__ . '/config.php';
if (is_file(__DIR__ . '/config.local.php')) $config = array_merge($config, require __DIR__ . '/config.local.php');
ini_set('display_errors', '0'); error_reporting(E_ALL);
session_name('hireswipe_session');
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]);
session_start();
try {
  $pdo = new PDO('mysql:host='.$config['db_host'].';dbname='.$config['db_name'].';charset=utf8mb4',$config['db_user'],$config['db_pass'],[
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES=>false
  ]);
} catch(Throwable $e) { http_response_code(503); exit('HireSwipe cannot connect to the database. Import database/hireswipe.sql and check app/config.local.php.'); }
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $page='home', array $params=[]): string {
  global $config;
  // Respect the folder in which HireSwipe is installed (e.g. /HireSwipe),
  // instead of sending every link/redirect to the web-server document root.
  $base = trim((string)($config['base_url'] ?? ''));
  if ($base === '') {
    $script = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    $base = rtrim(str_replace('\\', '/', dirname($script)), '/');
    if ($base === '.' || $base === '/') $base = '';
  }
  return $base . '/index.php?' . http_build_query(array_merge(['page'=>$page], $params));
}
function go(string $page='home', array $params=[]): never { header('Location: '.url($page,$params)); exit; }
function user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void { if (!user()) go('login'); }
function csrf(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void { if (!hash_equals(csrf(), (string)($_POST['csrf']??''))) { http_response_code(419); exit('Your session expired. Please go back and try again.'); } }
function flash(string $message, string $type='success'): void { $_SESSION['flash']=['message'=>$message,'type'=>$type]; }
function notify(PDO $pdo,int $uid,string $role,string $title,string $message,string $type='general'): void { $q=$pdo->prepare('SELECT master_notifications FROM users WHERE id=?'); $q->execute([$uid]); if(!(int)$q->fetchColumn()) return; $map=['invitation'=>'invitations','interview'=>'meetings','application'=>'applicants','match'=>'matches']; $key=$map[$type]??null; if($key){$q=$pdo->prepare('SELECT enabled FROM notification_settings WHERE user_id=? AND role=? AND setting_key=?');$q->execute([$uid,$role,$key]);$setting=$q->fetchColumn();if($setting!==false && !(int)$setting)return;} $q=$pdo->prepare('INSERT INTO notifications(user_id,role,title,message,type) VALUES(?,?,?,?,?)'); $q->execute([$uid,$role,$title,$message,$type]); }
function upload_file(string $field,string $kind): ?string {
  if (empty($_FILES[$field]) || $_FILES[$field]['error']===UPLOAD_ERR_NO_FILE) return null;
  $f=$_FILES[$field]; if ($f['error']!==UPLOAD_ERR_OK) throw new RuntimeException('Upload failed. Please choose the file again.');
  $limits=['image'=>1048576,'pdf'=>5242880]; $max=$limits[$kind]??1048576; if ($f['size']>$max) throw new RuntimeException($kind==='pdf'?'CV must be 5 MB or smaller.':'Image must be 1 MB or smaller.');
  $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']); $allowed=$kind==='pdf'?['application/pdf']:['image/jpeg','image/png'];
  if (!in_array($mime,$allowed,true)) throw new RuntimeException($kind==='pdf'?'Upload a PDF file.':'Upload a JPG or PNG image.');
  $ext=$mime==='image/png'?'png':($mime==='image/jpeg'?'jpg':'pdf'); $dir=dirname(__DIR__).'/uploads/'.($kind==='pdf'?'cvs':($field==='logo'?'logos':'profiles'));
  if (!is_dir($dir) && !mkdir($dir,0755,true)) throw new RuntimeException('Upload folder is not writable.');
  $name=bin2hex(random_bytes(18)).'.'.$ext; if (!move_uploaded_file($f['tmp_name'],$dir.'/'.$name)) throw new RuntimeException('Could not save the uploaded file.'); return 'uploads/'.basename($dir).'/'.$name;
}
function active_role(): string { return $_SESSION['role'] ?? 'seeker'; }
function profile(PDO $pdo): ?array { $u=user(); if(!$u)return null; $table=active_role()==='employer'?'employers':'seekers'; $q=$pdo->prepare("SELECT * FROM $table WHERE user_id=?"); $q->execute([$u['id']]); return $q->fetch()?:null; }
function e(string $s): string { return h($s); }
