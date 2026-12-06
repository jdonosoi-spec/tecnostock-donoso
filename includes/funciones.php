<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function escapar(?string $valor): string
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function longitudTexto(string $valor): int
{
    return function_exists('mb_strlen') ? mb_strlen($valor, 'UTF-8') : strlen($valor);
}

function tokenFormulario(): string
{
    if (empty($_SESSION['token_formulario'])) {
        $_SESSION['token_formulario'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['token_formulario'];
}

function validarTokenFormulario(): void
{
    $token = $_POST['token_formulario'] ?? '';
    if (!is_string($token) || !hash_equals(tokenFormulario(), $token)) {
        http_response_code(419);
        exit('El formulario expiró. Vuelve atrás, actualiza la página e inténtalo nuevamente.');
    }
}

function usuarioAutenticado(): bool
{
    return isset($_SESSION['usuario']['id']);
}

function exigirSesion(): void
{
    if (!usuarioAutenticado()) {
        header('Location: login.php');
        exit;
    }
}

function mensaje(string $texto, string $tipo = 'info'): void
{
    $_SESSION['mensaje'] = ['texto' => $texto, 'tipo' => $tipo];
}

function mostrarMensaje(): void
{
    if (!empty($_SESSION['mensaje'])) {
        $dato = $_SESSION['mensaje'];
        echo '<div class="aviso aviso-' . escapar($dato['tipo']) . '">' . escapar($dato['texto']) . '</div>';
        unset($_SESSION['mensaje']);
    }
}
