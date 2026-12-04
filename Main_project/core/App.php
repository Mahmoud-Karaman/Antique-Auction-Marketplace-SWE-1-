<?php

class App
{
    protected string $controllerName = 'HomeController';
    protected string $method = 'index';
    protected array $params = [];

    public function __construct()
    {
        $url = $this->parseUrl();

        // 1) تحديد اسم الـ Controller
        if (isset($url[0])) {
            $candidateController = ucfirst(strtolower($url[0])) . 'Controller';
            $controllerFile = __DIR__ . '/../app/controllers/' . $candidateController . '.php';

            if (file_exists($controllerFile)) {
                $this->controllerName = $candidateController;
                unset($url[0]);
            }
        }

        $finalControllerFile = __DIR__ . '/../app/controllers/' . $this->controllerName . '.php';
        if (!file_exists($finalControllerFile)) {
            http_response_code(404);
            exit("Controller file not found: {$this->controllerName}");
        }

        require_once $finalControllerFile;

        if (!class_exists($this->controllerName)) {
            http_response_code(500);
            exit("Controller class not found: {$this->controllerName}");
        }

        $controllerClass = $this->controllerName;
        $controllerInstance = new $controllerClass();

        if ($this->controllerName === 'CollectorController' && isset($url[1])) {
            $collectorViews = [
                'dashboard' => 'collector-dashboard.php',
                'bid-history' => 'bid-history.php',
            ];

            if (isset($collectorViews[$url[1]]) && !method_exists($controllerInstance, $url[1])) {
                require __DIR__ . '/../app/views/Collector/' . $collectorViews[$url[1]];
                return;
            }
        }

        // 2) تحديد الـ Method (الـ Action)
        if (isset($url[1])) {
            if (method_exists($controllerInstance, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        // 3) تجميع الـ Params الباقية
        $this->params = $url ? array_values($url) : [];

        // 4) تنفيذ الدالة وتمرير الباراميترات
        call_user_func_array([$controllerInstance, $this->method], $this->params);
    }

    private function parseUrl(): array
    {
        if (isset($_GET['url']) && $_GET['url'] !== '') {
            $cleanUrl = filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL);

            if ($cleanUrl === 'collector-dashboard.php') {
                return isset($_GET['item_id'])
                    ? ['collector', 'bid-history']
                    : ['collector', 'dashboard'];
            }

            if ($cleanUrl === 'bid-history.php') {
                return ['collector', 'bid-history'];
            }

            return explode('/', $cleanUrl);
        }

        return [];
    }
}