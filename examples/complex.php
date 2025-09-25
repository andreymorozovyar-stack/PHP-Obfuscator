<?php

// Сложный пример с множественными классами и функциями
class DatabaseConnection {
    private $host;
    private $username;
    private $password;
    private $database;
    private $connection;
    
    public function __construct($host, $username, $password, $database) {
        $this->host = $host;
        $this->username = $username;
        $this->password = $password;
        $this->database = $database;
    }
    
    public function connect() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->database}";
            $this->connection = new PDO($dsn, $this->username, $this->password);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return true;
        } catch (PDOException $e) {
            error_log("Ошибка подключения к БД: " . $e->getMessage());
            return false;
        }
    }
    
    public function query($sql, $params = []) {
        if (!$this->connection) {
            throw new Exception("Нет подключения к базе данных");
        }
        
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}

class UserService {
    private $db;
    private $cache;
    
    public function __construct(DatabaseConnection $db, CacheInterface $cache) {
        $this->db = $db;
        $this->cache = $cache;
    }
    
    public function getUserProfile($userId) {
        $cacheKey = "user_profile_{$userId}";
        
        // Проверяем кеш
        $cachedData = $this->cache->get($cacheKey);
        if ($cachedData !== null) {
            return $cachedData;
        }
        
        // Получаем данные из БД
        $sql = "SELECT u.*, p.avatar, p.bio FROM users u 
                LEFT JOIN profiles p ON u.id = p.user_id 
                WHERE u.id = ?";
        
        $result = $this->db->query($sql, [$userId]);
        $userData = $result->fetch(PDO::FETCH_ASSOC);
        
        if ($userData) {
            // Кешируем результат
            $this->cache->set($cacheKey, $userData, 3600);
        }
        
        return $userData;
    }
    
    public function updateUserProfile($userId, $data) {
        $sql = "UPDATE profiles SET avatar = ?, bio = ? WHERE user_id = ?";
        $result = $this->db->query($sql, [$data['avatar'], $data['bio'], $userId]);
        
        // Очищаем кеш
        $this->cache->delete("user_profile_{$userId}");
        
        return $result->rowCount() > 0;
    }
}

interface CacheInterface {
    public function get($key);
    public function set($key, $value, $ttl = 0);
    public function delete($key);
}

class RedisCache implements CacheInterface {
    private $redis;
    
    public function __construct($redis) {
        $this->redis = $redis;
    }
    
    public function get($key) {
        $data = $this->redis->get($key);
        return $data ? unserialize($data) : null;
    }
    
    public function set($key, $value, $ttl = 0) {
        return $this->redis->setex($key, $ttl, serialize($value));
    }
    
    public function delete($key) {
        return $this->redis->del($key);
    }
}

// Главная функция приложения
function initializeApplication() {
    $config = [
        'db_host' => 'localhost',
        'db_user' => 'root',
        'db_pass' => 'password',
        'db_name' => 'myapp'
    ];
    
    $db = new DatabaseConnection(
        $config['db_host'],
        $config['db_user'],
        $config['db_pass'],
        $config['db_name']
    );
    
    if (!$db->connect()) {
        throw new Exception("Не удалось подключиться к базе данных");
    }
    
    $redis = new Redis();
    $redis->connect('127.0.0.1', 6379);
    
    $cache = new RedisCache($redis);
    $userService = new UserService($db, $cache);
    
    return $userService;
}

?>


























