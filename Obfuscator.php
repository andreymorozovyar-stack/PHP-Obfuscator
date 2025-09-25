<?php

class Obfuscator {
    private $variableMap = [];
    private $functionMap = [];
    private $classMap = [];
    private $counter = 0;
    
    public function obfuscate($code) {
        // Удаляем комментарии
        $code = $this->removeComments($code);
        
        // Обфусцируем переменные
        $code = $this->obfuscateVariables($code);
        
        // Обфусцируем функции
        $code = $this->obfuscateFunctions($code);
        
        // Обфусцируем классы
        $code = $this->obfuscateClasses($code);
        
        // Минифицируем код
        $code = $this->minify($code);
        
        return $code;
    }
    
    private function removeComments($code) {
        // Удаляем однострочные комментарии
        $code = preg_replace('/\/\/.*$/m', '', $code);
        // Удаляем многострочные комментарии
        $code = preg_replace('/\/\*.*?\*\//s', '', $code);
        return $code;
    }
    
    private function obfuscateVariables($code) {
        // Находим все переменные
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
        // Находим все функции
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
        // Находим все классы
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
    
    private function minify($code) {
        // Удаляем лишние пробелы и переносы строк
        $code = preg_replace('/\s+/', ' ', $code);
        $code = trim($code);
        return $code;
    }
    
    private function generateRandomName() {
        $chars = 'abcdefghijklmnopqrstuvwxyz';
        $name = '';
        $length = rand(3, 8);
        
        for ($i = 0; $i < $length; $i++) {
            $name .= $chars[rand(0, strlen($chars) - 1)];
        }
        
        return $name . $this->counter++;
    }
}

?>


























