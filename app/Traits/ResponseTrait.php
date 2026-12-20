<?php

declare(strict_types=1);

namespace App\Traits;

trait ResponseTrait
{
    protected function isAjax(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower((string) $_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    protected function jsonResponse(array $payload, int $status = 200): void
    {
        if (ob_get_length()) {
            ob_clean();
        }
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function jsonError(string $message, int $status = 400, array $extra = []): void
    {
        $this->jsonResponse(array_merge([
            'ok' => false,
            'resultado' => $status,
            'mensaje' => $message,
        ], $extra), $status);
    }
}
