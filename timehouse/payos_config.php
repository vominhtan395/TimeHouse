<?php
/**
 * PHẦN 1: ĐỊNH NGHĨA CÁC INTERFACE CHUẨN (PSR-7, PSR-17, PSR-18)
 * Đây là phần "hồ sơ pháp lý" để PHP chấp nhận các lớp giả lập.
 */
namespace Psr\Http\Client {
    interface ClientInterface { public function sendRequest(\Psr\Http\Message\RequestInterface $request): \Psr\Http\Message\ResponseInterface; }
}

namespace Psr\Http\Message {
    interface MessageInterface { public function getBody(); }
    interface RequestInterface extends MessageInterface { public function getMethod(); public function getUri(); }
    interface ResponseInterface extends MessageInterface { public function getStatusCode(); }
    interface StreamInterface { public function __toString(); }
}

namespace Psr\Http\Message {
    interface RequestFactoryInterface { public function createRequest(string $method, $uri): RequestInterface; }
    interface UriFactoryInterface { public function createUri(string $uri); }
    interface StreamFactoryInterface { public function createStream(string $content = ''): StreamInterface; }
}

namespace Psr\Log {
    interface LoggerInterface {
        public function emergency($m, array $c = []); public function alert($m, array $c = []);
        public function critical($m, array $c = []); public function error($m, array $c = []);
        public function warning($m, array $c = []); public function notice($m, array $c = []);
        public function info($m, array $c = []); public function debug($m, array $c = []);
        public function log($l, $m, array $c = []);
    }
    class NullLogger implements LoggerInterface {
        public function emergency($m, array $c = []) {} public function alert($m, array $c = []) {}
        public function critical($m, array $c = []) {} public function error($m, array $c = []) {}
        public function warning($m, array $c = []) {} public function notice($m, array $c = []) {}
        public function info($m, array $c = []) {} public function debug($m, array $c = []) {}
        public function log($l, $m, array $c = []) {}
    }
}

namespace PsrDiscovery {
    class Discover {
        public static function httpClient() { return new \PayOS\MockClient(); }
        public static function httpRequestFactory() { return new \PayOS\MockFactory(); }
        public static function httpUriFactory() { return new \PayOS\MockFactory(); }
        public static function httpStreamFactory() { return new \PayOS\MockFactory(); }
    }
}

/**
 * PHẦN 2: CÁC LỚP GIẢ LẬP ĐÃ CÓ "NHÃN HIỆU" (IMPLEMENTS)
 */
namespace PayOS {
    class MockClient implements \Psr\Http\Client\ClientInterface {
        public function sendRequest(\Psr\Http\Message\RequestInterface $request): \Psr\Http\Message\ResponseInterface {
            $ch = curl_init((string)$request->getUri());
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $request->getMethod());
            curl_setopt($ch, CURLOPT_POSTFIELDS, (string)$request->getBody());
            $responseBody = curl_exec($ch);
            $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            return new MockResponse($statusCode, $responseBody);
        }
    }
    class MockResponse implements \Psr\Http\Message\ResponseInterface {
        private $s; private $b;
        public function __construct($s, $b) { $this->s = $s; $this->b = $b; }
        public function getStatusCode(): int { return (int)$this->s; }
        public function getBody() { return new MockStream($this->b); }
    }
    class MockStream implements \Psr\Http\Message\StreamInterface {
        private $b; public function __construct($b) { $this->b = $b; }
        public function __toString(): string { return (string)$this->b; }
    }
    class MockFactory implements \Psr\Http\Message\RequestFactoryInterface, \Psr\Http\Message\UriFactoryInterface, \Psr\Http\Message\StreamFactoryInterface {
        public function createRequest(string $m, $u): \Psr\Http\Message\RequestInterface { return new MockRequest($m, $u); }
        public function createUri(string $u) { return $u; }
        public function createStream(string $c = ''): \Psr\Http\Message\StreamInterface { return new MockStream($c); }
    }
    class MockRequest implements \Psr\Http\Message\RequestInterface {
        private $m; private $u; private $b;
        public function __construct($m, $u) { $this->m = $m; $this->u = $u; }
        public function getMethod(): string { return $this->m; }
        public function getUri() { return $this->u; }
        public function getBody() { return $this->b; }
        public function withBody($b) { $this->b = $b; return $this; }
        public function withHeader($n, $v) { return $this; } // Tạm bỏ qua header để gọn code
    }
}

/**
 * PHẦN 3: KHỞI TẠO (GLOBAL NAMESPACE)
 */
namespace {
    spl_autoload_register(function ($class) {
        $prefix = 'PayOS\\';
        $base_dir = __DIR__ . '/payos-sdk/';
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) return;
        $relative_class = substr($class, $len);
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
        if (file_exists($file)) { require $file; }
    });

    // --- ĐIỀN 3 MÃ CỦA BẠN VÀO ĐÂY ---
    $clientId = "41a234b1-0abf-49a1-aced-799fd0c41937"; 
    $apiKey = "c28a8454-aa13-4697-8d8d-a28db00f30b1";   
    $checksumKey = "f7e370336badd658a27b25c299f127d74f069893cd2f424cd6b9c96ccc4fe1b6"; 

    try {
        $payOS = new \PayOS\PayOS($clientId, $apiKey, $checksumKey);
    } catch (\Exception $e) {
        die("Lỗi kết nối: " . $e->getMessage());
    }
}