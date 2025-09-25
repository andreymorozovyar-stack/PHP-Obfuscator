<?php
require_once 'UltimateObfuscator.php';

$obfuscator = new UltimateObfuscator();

// Пример сложного кода для максимальной обфускации
$complexCode = '<?php

class SecurityManager {
    private $encryptionKey;
    private $database;
    private $logger;
    
    public function __construct($encryptionKey, $database, $logger) {
        $this->encryptionKey = $encryptionKey;
        $this->database = $database;
        $this->logger = $logger;
    }
    
    public function encryptData($data) {
        $iv = openssl_random_pseudo_bytes(16);
        $encrypted = openssl_encrypt($data, "AES-256-CBC", $this->encryptionKey, 0, $iv);
        return base64_encode($iv . $encrypted);
    }
    
    public function decryptData($encryptedData) {
        $data = base64_decode($encryptedData);
        $iv = substr($data, 0, 16);
        $encrypted = substr($data, 16);
        return openssl_decrypt($encrypted, "AES-256-CBC", $this->encryptionKey, 0, $iv);
    }
    
    public function validateUser($username, $password) {
        $query = "SELECT id, password_hash FROM users WHERE username = ?";
        $stmt = $this->database->prepare($query);
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user["password_hash"])) {
            $this->logger->log("User {$username} logged in successfully");
            return $user["id"];
        }
        
        $this->logger->log("Failed login attempt for user {$username}");
        return false;
    }
    
    public function generateToken($userId) {
        $payload = [
            "user_id" => $userId,
            "exp" => time() + 3600,
            "iat" => time()
        ];
        
        $header = base64_encode(json_encode(["typ" => "JWT", "alg" => "HS256"]));
        $payload = base64_encode(json_encode($payload));
        $signature = hash_hmac("sha256", $header . "." . $payload, $this->encryptionKey, true);
        $signature = base64_encode($signature);
        
        return $header . "." . $payload . "." . $signature;
    }
}

interface LoggerInterface {
    public function log($message, $level = "INFO");
}

class DatabaseLogger implements LoggerInterface {
    private $database;
    
    public function __construct($database) {
        $this->database = $database;
    }
    
    public function log($message, $level = "INFO") {
        $query = "INSERT INTO logs (message, level, created_at) VALUES (?, ?, NOW())";
        $stmt = $this->database->prepare($query);
        $stmt->execute([$message, $level]);
    }
}

// Главная функция приложения
function initializeSecuritySystem() {
    $config = [
        "db_host" => "localhost",
        "db_user" => "root", 
        "db_pass" => "secure_password",
        "db_name" => "secure_app",
        "encryption_key" => "your-secret-key-here"
    ];
    
    try {
        $pdo = new PDO(
            "mysql:host={$config[\"db_host\"]};dbname={$config[\"db_name\"]}",
            $config["db_user"],
            $config["db_pass"]
        );
        
        $logger = new DatabaseLogger($pdo);
        $securityManager = new SecurityManager($config["encryption_key"], $pdo, $logger);
        
        return $securityManager;
    } catch (Exception $e) {
        error_log("Security system initialization failed: " . $e->getMessage());
        return false;
    }
}

?>';

$obfuscatedCode = $obfuscator->obfuscate($complexCode);

echo "<h1>Демонстрация максимальной обфускации</h1>";
echo "<h2>Исходный код (" . strlen($complexCode) . " байт):</h2>";
echo "<pre style='background: #f5f5f5; padding: 20px; border-radius: 5px; overflow-x: auto;'>";
echo htmlspecialchars($complexCode);
echo "</pre>";

echo "<h2>Ультимативно обфусцированный код (" . strlen($obfuscatedCode) . " байт):</h2>";
echo "<pre style='background: #2c3e50; color: #ecf0f1; padding: 20px; border-radius: 5px; overflow-x: auto; word-break: break-all;'>";
echo htmlspecialchars($obfuscatedCode);
echo "</pre>";

$compression = round((1 - strlen($obfuscatedCode) / strlen($complexCode)) * 100, 1);
echo "<h2>Статистика:</h2>";
echo "<ul>";
echo "<li>Исходный размер: " . strlen($complexCode) . " байт</li>";
echo "<li>Обфусцированный размер: " . strlen($obfuscatedCode) . " байт</li>";
echo "<li>Сжатие: {$compression}%</li>";
echo "<li>Уровень защиты: Максимальный</li>";
echo "<li>Читаемость: 0%</li>";
echo "</ul>";
?>


























