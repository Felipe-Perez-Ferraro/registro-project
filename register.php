<?php
require_once 'config/config-database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $dni = trim($_POST['dni'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $contra1 = $_POST['contra1'] ?? '';
    $contra2 = $_POST['contra2'] ?? '';
    
    if (empty($nombre) || empty($apellido) || empty($dni) || empty($email) || empty($contra1)) {
        $error = 'Todos los campos son obligatorios';
    } elseif ($contra1 !== $contra2) {
        $error = 'Las contraseñas no coinciden';
    } elseif (strlen($contra1) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email no válido';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM usuario WHERE email = ? OR dni = ?");
        $stmt->execute([$email, $dni]);
        
        if ($stmt->fetch()) {
            $error = 'El email o DNI ya está registrado';
        } else {
            $hashed_password = password_hash($contra1, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuario (nombre, apellido, dni, email, contrasenia) VALUES (?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$nombre, $apellido, $dni, $email, $hashed_password])) {
                $success = 'Registro exitoso. Ahora puedes iniciar sesión.';
                $nombre = $apellido = $dni = $email = '';
            } else {
                $error = 'Error al registrar el usuario';
            }
        }
    }
}

include 'includes/header.php';
?>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-md mx-auto bg-white rounded-xl shadow-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
            <h2 class="text-2xl font-bold text-white text-center">Crear Cuenta</h2>
            <p class="text-blue-100 text-center text-sm mt-1">Regístrate para comenzar</p>
        </div>
        
        <div class="p-6">
            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Nombre</label>
                        <input type="text" name="nombre" value="<?php echo htmlspecialchars($nombre ?? ''); ?>" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Apellido</label>
                        <input type="text" name="apellido" value="<?php echo htmlspecialchars($apellido ?? ''); ?>" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">DNI</label>
                    <input type="text" name="dni" value="<?php echo htmlspecialchars($dni ?? ''); ?>" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Contraseña</label>
                    <input type="password" name="contra1" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Mínimo 6 caracteres</p>
                </div>
                
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Confirmar Contraseña</label>
                    <input type="password" name="contra2" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <button type="submit" 
                        class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold py-2 px-4 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition duration-200">
                    Registrarse
                </button>
            </form>
            
            <p class="text-center text-gray-600 mt-4">
                ¿Ya tienes cuenta? 
                <a href="login.php" class="text-blue-600 hover:text-blue-800 font-semibold">Iniciar Sesión</a>
            </p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>