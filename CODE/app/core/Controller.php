<?php

/** Base class of all controllers (the "C" of MVC). */
abstract class Controller
{
    protected function user(): ?array
    {
        return current_user();
    }

    /** Render app/views/<view>.php inside app/views/layout.php. */
    protected function view(string $view, array $data = [], string $title = ''): void
    {
        $errors = $_SESSION['errors'] ?? [];
        $flash  = $_SESSION['flash'] ?? null;
        $data['user'] = $this->user();
        extract($data);

        ob_start();
        require SR_ROOT . '/app/views/' . $view . '.php';
        $content = ob_get_clean();

        require SR_ROOT . '/app/views/layout.php';

        // Errors, old input and the flash message are shown once, then cleared.
        unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['flash']);
    }

    protected function redirect(string $route, array $params = []): void
    {
        $this->redirectUrl(url($route, $params));
    }

    protected function redirectUrl(string $location): void
    {
        if (defined('SR_TESTING')) {
            throw new ResponseSignal('redirect', $location);
        }
        header('Location: ' . $location);
        exit;
    }

    protected function json(array $data, int $status = 200): void
    {
        if (defined('SR_TESTING')) {
            throw new ResponseSignal('json', $data, $status);
        }
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    /** Remember errors + typed values, then go back to the form (Post/Redirect/Get). */
    protected function backWithErrors(string $route, array $errors, array $old = [], array $params = []): void
    {
        $_SESSION['errors'] = $errors;
        $_SESSION['old']    = $old;
        $this->redirect($route, $params);
    }

    protected function abort(int $status, string $message): void
    {
        if (!defined('SR_TESTING')) {
            http_response_code($status);
        }
        $this->view('error', ['status' => $status, 'message' => $message], 'Error ' . $status);
        if (defined('SR_TESTING')) {
            throw new ResponseSignal('abort', $message, $status);
        }
        exit;
    }

    /** Blocks forged form posts (CSRF). Works for normal forms ("csrf" field) and AJAX (header). */
    protected function verifyCsrf(): void
    {
        $sent = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
            $this->abort(419, 'Your session expired. Please go back and try again.');
        }
    }

    protected function jsonBody(): array
    {
        $raw = $GLOBALS['SR_JSON_BODY'] ?? file_get_contents('php://input');
        $decoded = json_decode((string) $raw, true);
        return is_array($decoded) ? $decoded : [];
    }
}
