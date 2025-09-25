<?php

// Простой пример класса для демонстрации
class UserManager {
    private $database;
    private $config;
    
    public function __construct($database, $config) {
        $this->database = $database;
        $this->config = $config;
    }
    
    public function createUser($username, $email, $password) {
        // Проверяем валидность данных
        if (empty($username) || empty($email)) {
            return false;
        }
        
        // Хешируем пароль
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Сохраняем в базу данных
        $query = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $result = $this->database->prepare($query);
        
        return $result->execute([$username, $email, $hashedPassword]);
    }
    
    public function getUserById($userId) {
        $query = "SELECT * FROM users WHERE id = ?";
        $stmt = $this->database->prepare($query);
        $stmt->execute([$userId]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}

// Функция для обработки запросов
function processUserRequest($requestData) {
    $userManager = new UserManager($database, $config);
    
    switch ($requestData['action']) {
        case 'create':
            return $userManager->createUser(
                $requestData['username'],
                $requestData['email'],
                $requestData['password']
            );
            
        case 'get':
            return $userManager->getUserById($requestData['userId']);
            
        default:
            return ['error' => 'Неизвестное действие'];
    }
}

?>


























