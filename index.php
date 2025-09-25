<?php
require_once 'Obfuscator.php';
require_once 'AdvancedObfuscator.php';
require_once 'SuperObfuscator.php';
require_once 'UltimateObfuscator.php';

$obfuscator = new Obfuscator();
$advancedObfuscator = new AdvancedObfuscator();
$superObfuscator = new SuperObfuscator();
$ultimateObfuscator = new UltimateObfuscator();

// Загружаем примеры кода
$examples = [
    'simple' => [
        'name' => 'Простой пример',
        'file' => 'examples/simple.php',
        'description' => 'Класс UserManager с базовыми функциями работы с пользователями'
    ],
    'complex' => [
        'name' => 'Сложный пример',
        'file' => 'examples/complex.php',
        'description' => 'Множественные классы с интерфейсами и зависимостями'
    ],
    'utility' => [
        'name' => 'Утилитарные функции',
        'file' => 'examples/utility.php',
        'description' => 'Вспомогательные функции для обработки данных'
    ]
];

// Обрабатываем примеры
$processedExamples = [];
foreach ($examples as $key => $example) {
    $originalCode = file_get_contents($example['file']);
    
    // Создаем разные уровни обфускации
    $basicObfuscated = $obfuscator->obfuscate($originalCode);
    $advancedObfuscated = $advancedObfuscator->obfuscate($originalCode);
    $superObfuscated = $superObfuscator->obfuscate($originalCode);
    $ultimateObfuscated = $ultimateObfuscator->obfuscate($originalCode);
    
    $processedExamples[$key] = [
        'name' => $example['name'],
        'description' => $example['description'],
        'original' => $originalCode,
        'levels' => [
            'basic' => [
                'name' => 'Базовый',
                'code' => $basicObfuscated,
                'size' => strlen($basicObfuscated),
                'compression' => round((1 - strlen($basicObfuscated) / strlen($originalCode)) * 100, 1)
            ],
            'advanced' => [
                'name' => 'Продвинутый',
                'code' => $advancedObfuscated,
                'size' => strlen($advancedObfuscated),
                'compression' => round((1 - strlen($advancedObfuscated) / strlen($originalCode)) * 100, 1)
            ],
            'super' => [
                'name' => 'Супер',
                'code' => $superObfuscated,
                'size' => strlen($superObfuscated),
                'compression' => round((1 - strlen($superObfuscated) / strlen($originalCode)) * 100, 1)
            ],
            'ultimate' => [
                'name' => 'Ультимативный',
                'code' => $ultimateObfuscated,
                'size' => strlen($ultimateObfuscated),
                'compression' => round((1 - strlen($ultimateObfuscated) / strlen($originalCode)) * 100, 1)
            ]
        ],
        'originalSize' => strlen($originalCode)
    ];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Обфускатор - Демонстрация</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .header p {
            font-size: 1.2em;
            opacity: 0.9;
        }
        
        .stats {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        .stat-item {
            text-align: center;
            background: rgba(255,255,255,0.1);
            padding: 15px 25px;
            border-radius: 10px;
            backdrop-filter: blur(10px);
        }
        
        .stat-number {
            font-size: 2em;
            font-weight: bold;
            color: #3498db;
        }
        
        .stat-label {
            font-size: 0.9em;
            opacity: 0.8;
        }
        
        .content {
            padding: 30px;
        }
        
        .example {
            margin-bottom: 40px;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .example-header {
            background: #f8f9fa;
            padding: 20px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .example-title {
            font-size: 1.5em;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .example-description {
            color: #666;
            font-size: 1.1em;
        }
        
        .code-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            min-height: 400px;
        }
        
        .code-panel {
            position: relative;
        }
        
        .code-panel:first-child {
            border-right: 1px solid #e0e0e0;
        }
        
        .code-header {
            background: #34495e;
            color: white;
            padding: 10px 15px;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .code-size {
            font-size: 0.9em;
            opacity: 0.8;
        }
        
        .code-content {
            padding: 20px;
            background: #f8f9fa;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            line-height: 1.4;
            max-height: 500px;
            overflow-y: auto;
            white-space: pre-wrap;
            word-break: break-all;
        }
        
        .original-code {
            background: #f8f9fa;
        }
        
        .obfuscated-code {
            background: #2c3e50;
            color: #ecf0f1;
        }
        
        .levels-container {
            margin-top: 20px;
        }
        
        .level-section {
            margin-bottom: 30px;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .level-header {
            background: #f5f5f5;
            padding: 15px 20px;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .level-header h3 {
            color: #2c3e50;
            margin: 0;
            font-size: 1.3em;
        }
        
        .level-stats {
            color: #666;
            font-size: 0.9em;
        }
        
        .level-basic .obfuscated-code {
            background: #e8f5e8;
            color: #2e7d32;
        }
        
        .level-advanced .obfuscated-code {
            background: #fff3e0;
            color: #e65100;
        }
        
        .level-super .obfuscated-code {
            background: #f3e5f5;
            color: #7b1fa2;
        }
        
        .level-ultimate .obfuscated-code {
            background: #2c3e50;
            color: #ecf0f1;
        }
        
        .compression-info {
            background: #e8f5e8;
            border: 1px solid #4caf50;
            border-radius: 5px;
            padding: 10px;
            margin: 15px 0;
            text-align: center;
            font-weight: bold;
            color: #2e7d32;
        }
        
        .features {
            background: #f8f9fa;
            padding: 30px;
            margin-top: 30px;
            border-radius: 10px;
        }
        
        .features h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .feature-item {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .feature-item.level-basic {
            border-left: 4px solid #4caf50;
        }
        
        .feature-item.level-advanced {
            border-left: 4px solid #ff9800;
        }
        
        .feature-item.level-super {
            border-left: 4px solid #9c27b0;
        }
        
        .feature-item.level-ultimate {
            border-left: 4px solid #2c3e50;
        }
        
        .feature-title {
            color: #3498db;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        @media (max-width: 768px) {
            .code-container {
                grid-template-columns: 1fr;
            }
            
            .stats {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i>🔒</i> PHP Обфускатор</h1>
            <p>Полная обфускация PHP кода для максимальной защиты</p>
            
            <div class="stats">
                <div class="stat-item">
                    <div class="stat-number"><?= count($processedExamples) ?></div>
                    <div class="stat-label">Примеров</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">4</div>
                    <div class="stat-label">Уровня защиты</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">95%</div>
                    <div class="stat-label">Максимальное сжатие</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Защита</div>
                </div>
            </div>
        </div>
        
        <div class="content">
            <?php foreach ($processedExamples as $example): ?>
            <div class="example">
                <div class="example-header">
                    <div class="example-title"><?= htmlspecialchars($example['name']) ?></div>
                    <div class="example-description"><?= htmlspecialchars($example['description']) ?></div>
                </div>
                
                <div class="levels-container">
                    <?php foreach ($example['levels'] as $levelKey => $level): ?>
                    <div class="level-section">
                        <div class="level-header">
                            <h3><?= $level['name'] ?> уровень</h3>
                            <div class="level-stats">
                                Размер: <?= $level['size'] ?> байт | 
                                Сжатие: <?= $level['compression'] ?>%
                            </div>
                        </div>
                        
                        <div class="code-container">
                            <div class="code-panel">
                                <div class="code-header">
                                    <span>Исходный код</span>
                                    <span class="code-size"><?= $example['originalSize'] ?> байт</span>
                                </div>
                                <div class="code-content original-code"><?= htmlspecialchars($example['original']) ?></div>
                            </div>
                            
                            <div class="code-panel">
                                <div class="code-header">
                                    <span><?= $level['name'] ?> обфускация</span>
                                    <span class="code-size"><?= $level['size'] ?> байт</span>
                                </div>
                                <div class="code-content obfuscated-code level-<?= $levelKey ?>"><?= htmlspecialchars($level['code']) ?></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
            
            <div class="features">
                <h2>Уровни обфускации</h2>
                <div class="features-grid">
                    <div class="feature-item level-basic">
                        <div class="feature-title">🟢 Базовый уровень</div>
                        <div>Переименование переменных, функций, классов. Удаление комментариев. Минификация кода.</div>
                    </div>
                    <div class="feature-item level-advanced">
                        <div class="feature-title">🟠 Продвинутый уровень</div>
                        <div>Все функции базового + обфускация строк, констант, добавление ложных переменных.</div>
                    </div>
                    <div class="feature-item level-super">
                        <div class="feature-title">🟣 Супер уровень</div>
                        <div>Все функции продвинутого + шифрование строк, обфускация массивов, динамическое выполнение.</div>
                    </div>
                    <div class="feature-item level-ultimate">
                        <div class="feature-title">⚫ Ультимативный уровень</div>
                        <div>Максимальная защита: многоуровневое шифрование, массовые ложные функции, полная обфускация.</div>
                    </div>
                </div>
                
                <h2 style="margin-top: 40px;">Техники защиты</h2>
                <div class="features-grid">
                    <div class="feature-item">
                        <div class="feature-title">Переименование переменных</div>
                        <div>Все переменные заменяются на случайные имена, что делает код нечитаемым</div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-title">Обфускация функций</div>
                        <div>Имена функций заменяются на бессмысленные комбинации символов</div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-title">Переименование классов</div>
                        <div>Классы получают новые имена, скрывая структуру приложения</div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-title">Шифрование строк</div>
                        <div>Строковые литералы шифруются с помощью base64 и других методов</div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-title">Ложный код</div>
                        <div>Добавление множества ложных функций и переменных для запутывания</div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-title">Многоуровневое шифрование</div>
                        <div>Код оборачивается в несколько слоев шифрования и динамического выполнения</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
