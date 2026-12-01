<?php

function e(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function redirect(
    string $url,
    ?string $message = null,
    string $type = 'success'
): never {
    if ($message !== null) {
        $_SESSION['flash_message'] = [
            'message' => $message,
            'type' => $type,
        ];
    }

    header("Location: {$url}");
    exit;
}



function csrf_token(): string
{
    if (empty($_SESSION['_token'])) {
        $_SESSION['_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' .
        e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['_token'] ?? '', $token)
    ) {
        http_response_code(419);
        exit('Invalid CSRF Token');
    }
}


function view(string $path, array $data = [], string $layout = 'layouts/app'): void
{
    extract($data, EXTR_SKIP);

    ob_start();

    require BASE_PATH . '/app/Views/' . $path . '.php';

    $content = ob_get_clean();

    require BASE_PATH . '/app/Views/' . $layout . '.php';
}


function flash_alert(): void
{
    if (!isset($_SESSION['flash_message'])) {
        return;
    }

    $flash = $_SESSION['flash_message'];
    unset($_SESSION['flash_message']);

    $types = [
        'success' => ['title' => 'موفقیت', 'icon' => '✓'],
        'error'   => ['title' => 'خطا', 'icon' => '✕'],
        'warning' => ['title' => 'هشدار', 'icon' => '!'],
        'info'    => ['title' => 'اطلاع‌رسانی', 'icon' => 'i'],
    ];

    $type = $types[$flash['type'] ?? ''] ?? $types['info'];
    $message = e($flash['message'] ?? '');

    echo '
    <div class="toast toast-' . e($flash['type'] ?? 'info') . '" id="flash-toast">
        <div class="toast-icon">' . $type['icon'] . '</div>
        <div class="toast-content">
            <strong>' . $type['title'] . '</strong>
            <p>' . $message . '</p>
        </div>
        <button class="toast-close" onclick="this.parentElement.remove()">×</button>
        <div class="toast-progress"></div>
    </div>';
}