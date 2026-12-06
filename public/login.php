<?php
require_once __DIR__ . '/../includes/vista.php';
require_once __DIR__ . '/../config/database.php';
if (usuarioAutenticado()) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarTokenFormulario();
    $correo = filter_var(trim($_POST['correo'] ?? ''), FILTER_VALIDATE_EMAIL);
    $clave = $_POST['clave'] ?? '';
    if (!$correo || !is_string($clave) || $clave === '') {
        $error = 'Escribe un correo y una contraseña válidos.';
    } else {
        $consulta = $pdo->prepare("SELECT id_usuario, nombre, correo, clave FROM usuarios WHERE correo = ? AND estado = 'activo'");
        $consulta->execute([$correo]);
        $usuario = $consulta->fetch();
        if ($usuario && password_verify($clave, $usuario['clave'])) {
            session_regenerate_id(true);
            $_SESSION['usuario'] = ['id' => (int)$usuario['id_usuario'], 'nombre' => $usuario['nombre']];
            header('Location: index.php'); exit;
        }
        $error = 'No pudimos iniciar sesión. Revisa tus datos e inténtalo otra vez.';
    }
}
encabezado('Iniciar sesión'); ?>
<section class="login-panel">
  <div class="login-decor"><span class="eyebrow">INVENTARIO SIN ENREDOS</span><h1>Todo en su lugar.<br><em>Stock bajo control.</em></h1><p>Una forma sencilla de cuidar el catálogo y saber qué entra y qué sale.</p><div class="mini-dato"><span>01</span> Productos claros</div><div class="mini-dato"><span>02</span> Movimientos al día</div></div>
  <form class="login-form" method="post">
    <span class="eyebrow">BIENVENIDO/A</span><h2>Iniciar sesión</h2><p>Ingresa con tu cuenta de inventario.</p>
    <?php if ($error): ?><div class="aviso aviso-error"><?= escapar($error) ?></div><?php endif; ?>
    <input type="hidden" name="token_formulario" value="<?= escapar(tokenFormulario()) ?>">
    <label>Correo electrónico<input type="email" name="correo" required autocomplete="username" placeholder="tu@correo.cl" value="<?= escapar($_POST['correo'] ?? '') ?>"></label>
    <label>Contraseña<input type="password" name="clave" required autocomplete="current-password" placeholder="Tu contraseña"></label>
    <button class="boton boton-principal ancho" type="submit">Entrar al inventario <span>→</span></button>
    <small class="ayuda">Cuenta de demostración: inventario@tecnostock.local<br>Contraseña temporal: TecnoStock2026!</small>
  </form>
</section>
<?php pie(); ?>
