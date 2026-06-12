<?php
require_once 'config/config-database.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

include 'includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <nav class="bg-white shadow-lg rounded-lg mb-8">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center py-4">
                <div class="flex justify-end items-center space-x-4">
                    <span class="text-gray-600">Hola, <strong class="text-gray-900"><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></strong></span>
                    <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                        Cerrar Sesión
                    </a>
                </div>
            </div>
        </div>
    </nav>
    
    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl shadow-xl overflow-hidden mb-8">
        <div class="px-8 py-12 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
                ¡Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre'] . ' ' . $_SESSION['usuario_apellido']); ?>!
            </h1>
            <p class="text-xl text-blue-100">
                Has iniciado sesión correctamente en el sistema
            </p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>