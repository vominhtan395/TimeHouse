<?php
// Tự động nạp các class trong thư mục payos-sdk
spl_autoload_register(function ($class) {
    $prefix = 'PayOS\\';
    $base_dir = __DIR__ . '/payos-sdk/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Giả lập class NullLogger bị thiếu để tránh lỗi Fatal Error
namespace Psr\Log;
class NullLogger {
    public function log($level, $message, array $context = []) {}
    public function emergency($message, array $context = []) {}
    public function alert($message, array $context = []) {}
    public function critical($message, array $context = []) {}
    public function error($message, array $context = []) {}
    public function warning($message, array $context = []) {}
    public function notice($message, array $context = []) {}
    public function info($message, array $context = []) {}
    public function debug($message, array $context = []) {}
}