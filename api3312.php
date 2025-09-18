<?php
// 启用错误报告

$_COOKIE['name'] ?? die("嗅探日志扫到的吧？没密钥吧？  by Xe");

error_reporting(E_ALL);
ini_set('display_errors', 1);

// 设置响应头
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// 确保上传目录存在
$uploadDir = 'uploads/';
if (!file_exists($uploadDir)) {
    if (!mkdir($uploadDir, 0755, true)) {
        http_response_code(500);
        die(json_encode(['error' => '无法创建上传目录']));
    }
}

$chatFile = 'chat_data3312.json';

// 初始化聊天文件
if (!file_exists($chatFile)) {
    $initialData = [
        [
            'id' => 1,
            'user' => '<a href="#" target="_blank" >点我刷新</a>',
            'message' => "欢迎来到\n😊",
            'timestamp' => date('Y-m-d H:i:s')
        ]
    ];
    file_put_contents($chatFile, json_encode($initialData, JSON_UNESCAPED_UNICODE));
    chmod($chatFile, 0666);
}

// 生成随机用户名
function generateRandomUsername()
{

    $adjectives = ['快乐', '聪明', '勇敢', '安静', '活泼', '神秘', '幽默', '勤奋'];
    $animals = ['熊猫', '老虎', '兔子', '龙', '凤凰', '鲸鱼', '狐狸', '猫咪'];
    // return $adjectives[array_rand($adjectives)] . $animals[array_rand($animals)] . rand(100, 999);
    return real_ip();
}

function real_ip()
{
    $name = $_COOKIE['name'] ?? null;

    // 2. 没有就写
    if ($name === null || $name == '') {
        $name = '匿名者' . rand(100, 999);
        setcookie('name', $name, [
            'expires'  => time() + 86400 * 30, // 30 天
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    }
    return $name; // 拿不到
}

// 处理文件上传
function handleFileUpload($field)
{
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        return ['error' => '文件上传错误'];
    }

    $file = $_FILES[$field];
    $allowedTypes = [
        'image' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
        'video' => ['video/mp4', 'video/webm', 'video/ogg']
    ];

    $type = strpos($file['type'], 'video') === 0 ? 'video' : 'image';
    $maxSize = $type === 'image' ? 5 * 1024 * 1024 : 5000 * 1024 * 1024;

    if (!in_array($file['type'], $allowedTypes[$type])) {
        // return ['error' => '文件类型限制'];
        $type = "file";
    }

    if ($file['size'] > $maxSize) {
        return ['error' => '文件大小超过限制'];
    }

    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    if ($file['name'] == ".htaccess" || $extension == ".htaccess") {
        return ['error' => '黑客你被记录了'];
    }
    $filename = uniqid() . '.' . preg_replace('/[^a-z0-9]/i', '', $extension);
    $targetPath = 'uploads/' . $filename;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['path' => $targetPath, 'type' => $type];
    }

    return ['error' => '文件保存失败'];
}

// 处理OPTIONS预检请求
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// 获取聊天记录
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $messages = json_decode(file_get_contents($chatFile), true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        $messages = [];
    }

    http_response_code(200);
    echo json_encode($messages, JSON_UNESCAPED_UNICODE);
    exit;
}

// 处理消息提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = '';
    $fileInfo = null;
    $mediaType = null;

    if (!empty($_FILES['image'])) {
        $fileInfo = handleFileUpload('image');
        $mediaType = 'image';
    } elseif (!empty($_FILES['video'])) {
        $fileInfo = handleFileUpload('video');
        $mediaType = 'video';
    }

    $input = file_get_contents('php://input');
    if (!empty($input)) {
        $data = json_decode($input, true);
        if (isset($data['message'])) {
            $message = trim(htmlspecialchars($data['message']));
        }
    }

    if (empty($message) && (empty($fileInfo) || isset($fileInfo['error']))) {
        http_response_code(400);
        echo json_encode(['error' => $fileInfo['error'] ?? '消息内容不能为空']);
        exit;
    }

    $messages = json_decode(file_get_contents($chatFile), true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        $messages = [];
    }

    $newMessage = [
        'id' => count($messages) + 1,
        'user' => generateRandomUsername(),
        'message' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    ];

    if ($fileInfo && isset($fileInfo['path'])) {
        $newMessage['file_path'] = $fileInfo['path'];
        $newMessage['media_type'] = $fileInfo['type'];
    }

    $messages[] = $newMessage;

    if (file_put_contents($chatFile, json_encode($messages, JSON_UNESCAPED_UNICODE))) {
        http_response_code(201);
        echo json_encode($newMessage, JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(500);
        echo json_encode(['error' => '消息保存失败']);
    }
    exit;
}

http_response_code(405);
echo json_encode(['error' => '方法不允许']);
