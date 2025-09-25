<?php

class SuperObfuscator {
    private $variableMap = [];
    private $functionMap = [];
    private $classMap = [];
    private $constantMap = [];
    private $stringMap = [];
    private $arrayMap = [];
    private $counter = 0;
    private $fakeCode = [];
    
    public function obfuscate($code) {
        // Генерируем ложный код
        $this->generateFakeCode();
        
        // Удаляем комментарии
        $code = $this->removeComments($code);
        
        // Обфусцируем строки с шифрованием
        $code = $this->obfuscateStrings($code);
        
        // Обфусцируем массивы
        $code = $this->obfuscateArrays($code);
        
        // Обфусцируем константы
        $code = $this->obfuscateConstants($code);
        
        // Обфусцируем переменные
        $code = $this->obfuscateVariables($code);
        
        // Обфусцируем функции
        $code = $this->obfuscateFunctions($code);
        
        // Обфусцируем классы
        $code = $this->obfuscateClasses($code);
        
        // Добавляем динамическое выполнение
        $code = $this->addDynamicExecution($code);
        
        // Добавляем ложный код
        $code = $this->injectFakeCode($code);
        
        // Создаем обертку с шифрованием
        $code = $this->createEncryptedWrapper($code);
        
        return $code;
    }
    
    private function removeComments($code) {
        $code = preg_replace('/\/\/.*$/m', '', $code);
        $code = preg_replace('/\/\*.*?\*\//s', '', $code);
        $code = preg_replace('/#.*$/m', '', $code);
        return $code;
    }
    
    private function obfuscateStrings($code) {
        // Находим все строки
        preg_match_all('/"([^"\\\\]*(?:\\\\.[^"\\\\]*)*)"/', $code, $matches);
        $strings = array_unique($matches[1]);
        
        foreach ($strings as $string) {
            if (strlen($string) > 2) {
                if (!isset($this->stringMap[$string])) {
                    $encrypted = $this->encryptString($string);
                    $this->stringMap[$string] = $encrypted;
                }
                $code = str_replace('"' . $string . '"', $this->stringMap[$string], $code);
            }
        }
        
        return $code;
    }
    
    private function obfuscateArrays($code) {
        // Находим массивы
        preg_match_all('/\[([^\]]+)\]/', $code, $matches);
        $arrays = array_unique($matches[1]);
        
        foreach ($arrays as $array) {
            if (strlen($array) > 5) {
                if (!isset($this->arrayMap[$array])) {
                    $this->arrayMap[$array] = $this->generateArrayCode($array);
                }
                $code = str_replace('[' . $array . ']', $this->arrayMap[$array], $code);
            }
        }
        
        return $code;
    }
    
    private function obfuscateConstants($code) {
        preg_match_all('/define\s*\(\s*["\']([^"\']+)["\']/', $code, $matches);
        $constants = array_unique($matches[1]);
        
        foreach ($constants as $constant) {
            if (!isset($this->constantMap[$constant])) {
                $this->constantMap[$constant] = $this->generateRandomName();
            }
            $code = str_replace($constant, $this->constantMap[$constant], $code);
        }
        
        return $code;
    }
    
    private function obfuscateVariables($code) {
        preg_match_all('/\$([a-zA-Z_][a-zA-Z0-9_]*)/', $code, $matches);
        $variables = array_unique($matches[1]);
        
        foreach ($variables as $var) {
            if (!isset($this->variableMap[$var])) {
                $this->variableMap[$var] = $this->generateRandomName();
            }
            $code = str_replace('$' . $var, '$' . $this->variableMap[$var], $code);
        }
        
        return $code;
    }
    
    private function obfuscateFunctions($code) {
        preg_match_all('/function\s+([a-zA-Z_][a-zA-Z0-9_]*)/', $code, $matches);
        $functions = array_unique($matches[1]);
        
        foreach ($functions as $func) {
            if (!isset($this->functionMap[$func])) {
                $this->functionMap[$func] = $this->generateRandomName();
            }
            $code = str_replace('function ' . $func, 'function ' . $this->functionMap[$func], $code);
            $code = preg_replace('/\b' . $func . '\s*\(/', $this->functionMap[$func] . '(', $code);
        }
        
        return $code;
    }
    
    private function obfuscateClasses($code) {
        preg_match_all('/class\s+([a-zA-Z_][a-zA-Z0-9_]*)/', $code, $matches);
        $classes = array_unique($matches[1]);
        
        foreach ($classes as $class) {
            if (!isset($this->classMap[$class])) {
                $this->classMap[$class] = $this->generateRandomName();
            }
            $code = str_replace('class ' . $class, 'class ' . $this->classMap[$class], $code);
            $code = preg_replace('/\b' . $class . '\b/', $this->classMap[$class], $code);
        }
        
        return $code;
    }
    
    private function addDynamicExecution($code) {
        // Заменяем некоторые вызовы функций на динамическое выполнение
        $code = preg_replace('/echo\s+([^;]+);/', 'eval("echo " . $1 . ";");', $code);
        $code = preg_replace('/print\s+([^;]+);/', 'eval("print " . $1 . ";");', $code);
        
        return $code;
    }
    
    private function generateFakeCode() {
        $this->fakeCode = [
            'class ' . $this->generateRandomName() . ' { private $' . $this->generateRandomName() . '; public function ' . $this->generateRandomName() . '() { return ' . rand(1, 100) . '; } }',
            'function ' . $this->generateRandomName() . '($' . $this->generateRandomName() . ') { return $' . $this->generateRandomName() . ' + ' . rand(1, 50) . '; }',
            '$' . $this->generateRandomName() . ' = ' . rand(1, 1000) . '; $' . $this->generateRandomName() . ' = "' . $this->generateRandomString() . '";',
            'if (' . rand(0, 1) . ') { $' . $this->generateRandomName() . ' = ' . rand(1, 100) . '; } else { $' . $this->generateRandomName() . ' = ' . rand(1, 100) . '; }',
            'for ($' . $this->generateRandomName() . ' = 0; $' . $this->generateRandomName() . ' < ' . rand(1, 10) . '; $' . $this->generateRandomName() . '++) { $' . $this->generateRandomName() . '++; }'
        ];
    }
    
    private function injectFakeCode($code) {
        $fakeCode = implode(' ', $this->fakeCode);
        return '<?php ' . $fakeCode . ' ' . $code;
    }
    
    private function createEncryptedWrapper($code) {
        $key = $this->generateRandomString(16);
        $encrypted = base64_encode($code);
        
        $wrapper = '<?php $' . $this->generateRandomName() . ' = "' . $encrypted . '"; $' . $this->generateRandomName() . ' = base64_decode($' . $this->generateRandomName() . '); eval($' . $this->generateRandomName() . '); ?>';
        
        return $wrapper;
    }
    
    private function encryptString($string) {
        $key = $this->generateRandomString(8);
        $encrypted = base64_encode($string);
        return 'base64_decode("' . $encrypted . '")';
    }
    
    private function generateArrayCode($array) {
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
    
    private function minify($code) {
        $code = preg_replace('/\s+/', ' ', $code);
        $code = trim($code);
        return $code;
    }
    
    private function generateRandomName() {
        $chars = 'abcdefghijklmnopqrstuvwxyz';
        $name = '';
        $length = rand(4, 12);
        
        for ($i = 0; $i < $length; $i++) {
            $name .= $chars[rand(0, strlen($chars) - 1)];
        }
        
        return $name . $this->counter++;
    }
    
    private function generateRandomString($length = null) {
        if ($length === null) {
            $length = rand(8, 20);
        }
        
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $string = '';
        
        for ($i = 0; $i < $length; $i++) {
            $string .= $chars[rand(0, strlen($chars) - 1)];
        }
        
        return $string;
    }
}

?>


























