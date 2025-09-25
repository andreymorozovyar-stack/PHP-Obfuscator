<?php

class UltimateObfuscator {
    private $maps = [
        'variables' => [],
        'functions' => [],
        'classes' => [],
        'constants' => [],
        'strings' => [],
        'arrays' => [],
        'properties' => []
    ];
    private $counter = 0;
    private $fakeCode = [];
    private $encryptionKey;
    
    public function __construct() {
        $this->encryptionKey = $this->generateKey();
    }
    
    public function obfuscate($code) {
        // Генерируем ложный код
        $this->generateMassiveFakeCode();
        
        // Удаляем все комментарии и документацию
        $code = $this->removeAllComments($code);
        
        // Обфусцируем строки с многоуровневым шифрованием
        $code = $this->obfuscateStringsAdvanced($code);
        
        // Обфусцируем массивы и объекты
        $code = $this->obfuscateArraysAdvanced($code);
        
        // Обфусцируем константы
        $code = $this->obfuscateConstants($code);
        
        // Обфусцируем переменные
        $code = $this->obfuscateVariables($code);
        
        // Обфусцируем функции
        $code = $this->obfuscateFunctions($code);
        
        // Обфусцируем классы
        $code = $this->obfuscateClasses($code);
        
        // Обфусцируем свойства классов
        $code = $this->obfuscateProperties($code);
        
        // Добавляем динамическое выполнение
        $code = $this->addAdvancedDynamicExecution($code);
        
        // Добавляем ложный код
        $code = $this->injectMassiveFakeCode($code);
        
        // Создаем многоуровневую обертку
        $code = $this->createMultiLayerWrapper($code);
        
        // Финальная минификация
        $code = $this->ultimateMinify($code);
        
        return $code;
    }
    
    private function removeAllComments($code) {
        // Удаляем все виды комментариев
        $code = preg_replace('/\/\/.*$/m', '', $code);
        $code = preg_replace('/\/\*.*?\*\//s', '', $code);
        $code = preg_replace('/#.*$/m', '', $code);
        $code = preg_replace('/\/\*[\s\S]*?\*\//', '', $code);
        return $code;
    }
    
    private function obfuscateStringsAdvanced($code) {
        // Находим все строки
        preg_match_all('/"([^"\\\\]*(?:\\\\.[^"\\\\]*)*)"/', $code, $matches);
        $strings = array_unique($matches[1]);
        
        foreach ($strings as $string) {
            if (strlen($string) > 1) {
                if (!isset($this->maps['strings'][$string])) {
                    $this->maps['strings'][$string] = $this->createStringObfuscation($string);
                }
                $code = str_replace('"' . $string . '"', $this->maps['strings'][$string], $code);
            }
        }
        
        return $code;
    }
    
    private function obfuscateArraysAdvanced($code) {
        // Находим массивы
        preg_match_all('/\[([^\]]+)\]/', $code, $matches);
        $arrays = array_unique($matches[1]);
        
        foreach ($arrays as $array) {
            if (strlen($array) > 3) {
                if (!isset($this->maps['arrays'][$array])) {
                    $this->maps['arrays'][$array] = $this->createArrayObfuscation($array);
                }
                $code = str_replace('[' . $array . ']', $this->maps['arrays'][$array], $code);
            }
        }
        
        return $code;
    }
    
    private function obfuscateConstants($code) {
        preg_match_all('/define\s*\(\s*["\']([^"\']+)["\']/', $code, $matches);
        $constants = array_unique($matches[1]);
        
        foreach ($constants as $constant) {
            if (!isset($this->maps['constants'][$constant])) {
                $this->maps['constants'][$constant] = $this->generateRandomName();
            }
            $code = str_replace($constant, $this->maps['constants'][$constant], $code);
        }
        
        return $code;
    }
    
    private function obfuscateVariables($code) {
        preg_match_all('/\$([a-zA-Z_][a-zA-Z0-9_]*)/', $code, $matches);
        $variables = array_unique($matches[1]);
        
        foreach ($variables as $var) {
            if (!isset($this->maps['variables'][$var])) {
                $this->maps['variables'][$var] = $this->generateRandomName();
            }
            $code = str_replace('$' . $var, '$' . $this->maps['variables'][$var], $code);
        }
        
        return $code;
    }
    
    private function obfuscateFunctions($code) {
        preg_match_all('/function\s+([a-zA-Z_][a-zA-Z0-9_]*)/', $code, $matches);
        $functions = array_unique($matches[1]);
        
        foreach ($functions as $func) {
            if (!isset($this->maps['functions'][$func])) {
                $this->maps['functions'][$func] = $this->generateRandomName();
            }
            $code = str_replace('function ' . $func, 'function ' . $this->maps['functions'][$func], $code);
            $code = preg_replace('/\b' . $func . '\s*\(/', $this->maps['functions'][$func] . '(', $code);
        }
        
        return $code;
    }
    
    private function obfuscateClasses($code) {
        preg_match_all('/class\s+([a-zA-Z_][a-zA-Z0-9_]*)/', $code, $matches);
        $classes = array_unique($matches[1]);
        
        foreach ($classes as $class) {
            if (!isset($this->maps['classes'][$class])) {
                $this->maps['classes'][$class] = $this->generateRandomName();
            }
            $code = str_replace('class ' . $class, 'class ' . $this->maps['classes'][$class], $code);
            $code = preg_replace('/\b' . $class . '\b/', $this->maps['classes'][$class], $code);
        }
        
        return $code;
    }
    
    private function obfuscateProperties($code) {
        preg_match_all('/\$this->([a-zA-Z_][a-zA-Z0-9_]*)/', $code, $matches);
        $properties = array_unique($matches[1]);
        
        foreach ($properties as $prop) {
            if (!isset($this->maps['properties'][$prop])) {
                $this->maps['properties'][$prop] = $this->generateRandomName();
            }
            $code = str_replace('$this->' . $prop, '$this->' . $this->maps['properties'][$prop], $code);
        }
        
        return $code;
    }
    
    private function addAdvancedDynamicExecution($code) {
        // Заменяем вызовы функций на динамическое выполнение
        $code = preg_replace('/echo\s+([^;]+);/', 'eval("echo " . $1 . ";");', $code);
        $code = preg_replace('/print\s+([^;]+);/', 'eval("print " . $1 . ";");', $code);
        $code = preg_replace('/var_dump\s+([^;]+);/', 'eval("var_dump(" . $1 . ");");', $code);
        
        return $code;
    }
    
    private function generateMassiveFakeCode() {
        $this->fakeCode = [];
        
        // Генерируем множество ложных классов
        for ($i = 0; $i < 15; $i++) {
            $this->fakeCode[] = 'class ' . $this->generateRandomName() . ' { private $' . $this->generateRandomName() . '; public function ' . $this->generateRandomName() . '() { return ' . rand(1, 1000) . '; } }';
        }
        
        // Генерируем ложные функции
        for ($i = 0; $i < 20; $i++) {
            $this->fakeCode[] = 'function ' . $this->generateRandomName() . '($' . $this->generateRandomName() . ') { return $' . $this->generateRandomName() . ' + ' . rand(1, 100) . '; }';
        }
        
        // Генерируем ложные переменные
        for ($i = 0; $i < 30; $i++) {
            $this->fakeCode[] = '$' . $this->generateRandomName() . ' = ' . rand(1, 10000) . ';';
        }
        
        // Генерируем ложные условия
        for ($i = 0; $i < 10; $i++) {
            $this->fakeCode[] = 'if (' . rand(0, 1) . ') { $' . $this->generateRandomName() . ' = ' . rand(1, 100) . '; } else { $' . $this->generateRandomName() . ' = ' . rand(1, 100) . '; }';
        }
        
        // Генерируем ложные циклы
        for ($i = 0; $i < 8; $i++) {
            $this->fakeCode[] = 'for ($' . $this->generateRandomName() . ' = 0; $' . $this->generateRandomName() . ' < ' . rand(1, 20) . '; $' . $this->generateRandomName() . '++) { $' . $this->generateRandomName() . '++; }';
        }
    }
    
    private function injectMassiveFakeCode($code) {
        $fakeCode = implode(' ', $this->fakeCode);
        return '<?php ' . $fakeCode . ' ' . $code;
    }
    
    private function createMultiLayerWrapper($code) {
        $layer1 = base64_encode($code);
        $layer2 = base64_encode($layer1);
        $layer3 = base64_encode($layer2);
        
        $var1 = $this->generateRandomName();
        $var2 = $this->generateRandomName();
        $var3 = $this->generateRandomName();
        $var4 = $this->generateRandomName();
        
        $wrapper = '<?php $' . $var1 . ' = "' . $layer3 . '"; $' . $var2 . ' = base64_decode($' . $var1 . '); $' . $var3 . ' = base64_decode($' . $var2 . '); $' . $var4 . ' = base64_decode($' . $var3 . '); eval($' . $var4 . '); ?>';
        
        return $wrapper;
    }
    
    private function createStringObfuscation($string) {
        $methods = [
            'base64_decode("' . base64_encode($string) . '")',
            'str_rot13(str_rot13("' . str_rot13($string) . '"))',
            'strrev(strrev("' . strrev($string) . '"))',
            'chr(' . implode(').chr(', array_map('ord', str_split($string))) . ')'
        ];
        
        return $methods[array_rand($methods)];
    }
    
    private function createArrayObfuscation($array) {
        $elements = explode(',', $array);
        $newElements = [];
        
        foreach ($elements as $element) {
            $element = trim($element);
            if (strpos($element, '"') === 0) {
                $newElements[] = 'base64_decode("' . base64_encode(trim($element, '"')) . '")';
            } else {
                $newElements[] = $element;
            }
        }
        
        return '[' . implode(',', $newElements) . ']';
    }
    
    private function ultimateMinify($code) {
        // Удаляем все пробелы кроме необходимых
        $code = preg_replace('/\s+/', ' ', $code);
        $code = preg_replace('/\s*([{}();,])\s*/', '$1', $code);
        $code = trim($code);
        
        return $code;
    }
    
    private function generateRandomName() {
        $chars = 'abcdefghijklmnopqrstuvwxyz';
        $name = '';
        $length = rand(6, 15);
        
        for ($i = 0; $i < $length; $i++) {
            $name .= $chars[rand(0, strlen($chars) - 1)];
        }
        
        return $name . $this->counter++;
    }
    
    private function generateKey() {
        return bin2hex(random_bytes(16));
    }
}

?>


























