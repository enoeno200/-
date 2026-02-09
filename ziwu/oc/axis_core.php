<?php
// AXIS CORE v6.0 - Fully Compatible
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); 
date_default_timezone_set('Asia/Shanghai');

$ADMIN_PASS = "yiluo200";
$DB_FILE = 'axis_db.sqlite';

try {
    $db = new PDO("sqlite:$DB_FILE");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec("CREATE TABLE IF NOT EXISTS works (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        category TEXT, title TEXT, cover_img TEXT, content TEXT,
        tags TEXT DEFAULT '[]', likes INTEGER DEFAULT 0,
        date DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
} catch(PDOException $e) {
    echo json_encode(['status'=>'error', 'msg'=>$e->getMessage()]); exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// READ
if ($action === 'get_works') {
    $cat = $_GET['category'] ?? 'all';
    $stmt = $db->prepare("SELECT * FROM works WHERE category = ? ORDER BY date DESC");
    $stmt->execute([$cat]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// WRITE (Auth Required)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['password'] ?? '') !== $ADMIN_PASS) exit(json_encode(['status'=>'error']));
    
    // Simple Add
    if ($action === 'add_work') {
        $stmt = $db->prepare("INSERT INTO works (category, title, content) VALUES (?, ?, ?)");
        $stmt->execute([$_POST['category'], $_POST['title'], 'New Content']);
        echo json_encode(['status'=>'success']);
    }
    
    // Simple Delete
    if ($action === 'delete_work') {
        $db->prepare("DELETE FROM works WHERE id = ?")->execute([$_POST['id']]);
        echo json_encode(['status'=>'success']);
    }
    
    // Update Text
    if ($action === 'update_text') {
        $stmt = $db->prepare("UPDATE works SET content = ? WHERE id = ?");
        $stmt->execute([$_POST['content'], $_POST['id']]);
        echo json_encode(['status'=>'success']);
    }

    exit;
}
?>