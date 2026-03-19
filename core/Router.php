<?php
// ─────────────────────────────────────────────────────────
// ROUTER — Maps URL segments to controller/method
// ─────────────────────────────────────────────────────────
class Router {

    public function dispatch(string $url): void {
        $segments  = explode('/', trim($url, '/'));
        $role      = $segments[0] ?? '';
        $action    = $segments[1] ?? 'index';
        $param     = $segments[2] ?? null;
        $subParam  = $segments[3] ?? null;

        // Build method name: e.g. "jobs/create" → "jobs_create"
        $method = str_replace('/', '_', $action);
        $method = str_replace('-', '_', $method);

        // Role → Controller map
        $map = [
            ''         => ['AuthController',      'login'],
            'login'    => ['AuthController',      'login'],
            'logout'   => ['AuthController',      'logout'],
            'forgot-password' => ['AuthController', 'forgot_password'],
            'verify-otp'      => ['AuthController', 'verify_otp'],
            'reset-password'  => ['AuthController', 'reset_password'],
            'success-stories' => ['PublicController', 'success_stories'],
            'public'   => ['PublicController',   $method],
            'admin'    => ['AdminController',    $method],
            'company'  => ['CompanyController',  $method],
            'student'  => ['StudentController',  $method],
            'officer'  => ['OfficerController',  $method],
            'mentor'   => ['MentorController',   $method],
            'expert'   => ['ExpertController',   $method],
            'api'      => ['ApiController',      $method],
            'sse'      => ['SseController',      $method],
        ];

        if (isset($map[$role])) {
            [$controllerName, $resolvedMethod] = $map[$role];
        } else {
            $controllerName = 'PublicController';
            $resolvedMethod = 'notFound';
        }

        $controllerFile = APP_ROOT . "/controllers/{$controllerName}.php";
        if (!file_exists($controllerFile)) {
            $this->show404();
            return;
        }

        require_once $controllerFile;
        $controller = new $controllerName();

        // Check if a combined method exists (e.g., jobs_view, companies_edit)
        $combinedMethod = $method . '_' . str_replace('-', '_', (string)$param);
        if ($param && method_exists($controller, $combinedMethod)) {
            $resolvedMethod = $combinedMethod;
            $param    = $subParam; // Shift param left
            $subParam = $segments[4] ?? null;
        }

        if (!method_exists($controller, $resolvedMethod)) {
            $this->show404();
            return;
        }

        $controller->$resolvedMethod($param, $subParam);
    }

    private function show404(): void {
        http_response_code(404);
        require_once APP_ROOT . '/views/public/404.php';
    }
}
