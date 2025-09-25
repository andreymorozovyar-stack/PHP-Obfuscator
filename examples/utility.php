<?php

// Утилитарные функции для работы с данными
class DataProcessor {
    private $logger;
    
    public function __construct(LoggerInterface $logger) {
        $this->logger = $logger;
    }
    
    public function sanitizeInput($input) {
        if (is_array($input)) {
            return array_map([$this, 'sanitizeInput'], $input);
        }
        
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    
    public function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    public function generateToken($length = 32) {
        return bin2hex(random_bytes($length / 2));
    }
    
    public function hashPassword($password) {
        return password_hash($password, PASSWORD_ARGON2ID);
    }
    
    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
}

class LoggerInterface {
    public function log($message, $level = 'INFO') {
        $timestamp = date('Y-m-d H:i:s');
        $logMessage = "[{$timestamp}] [{$level}] {$message}" . PHP_EOL;
        file_put_contents('app.log', $logMessage, FILE_APPEND | LOCK_EX);
    }
}

// Функции для работы с файлами
function uploadFile($file, $uploadDir) {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    
    if (!in_array($file['type'], $allowedTypes)) {
        throw new Exception('Недопустимый тип файла');
    }
    
    $fileName = uniqid() . '_' . $file['name'];
    $filePath = $uploadDir . '/' . $fileName;
    
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        return $fileName;
    }
    
    throw new Exception('Ошибка загрузки файла');
}

function deleteFile($filePath) {
    if (file_exists($filePath)) {
        return unlink($filePath);
    }
    return false;
}

// Функции для работы с JSON
function encodeJson($data) {
    return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}

function decodeJson($json) {
    $data = json_decode($json, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Ошибка декодирования JSON: ' . json_last_error_msg());
    }
    
    return $data;
}

?>


























