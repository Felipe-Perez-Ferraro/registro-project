# Registro Project

Aplicacion web simple de registro e inicio de sesion desarrollada en PHP y MySQL. El proyecto permite crear usuarios, validar credenciales, mantener una sesion activa y mostrar una pantalla de bienvenida protegida para usuarios autenticados.

## Descripcion

El sistema esta pensado como una base practica para manejar autenticacion de usuarios. Incluye un formulario de registro con validaciones, un formulario de login, cierre de sesion y una pagina privada a la que solo se puede acceder despues de iniciar sesion correctamente.

Durante el registro se solicitan nombre, apellido, DNI, email y contrasena. La aplicacion valida campos obligatorios, formato de email, coincidencia de contrasenas, longitud minima y evita registros duplicados por email o DNI. Las contrasenas se guardan usando `password_hash`, y el login verifica las credenciales con `password_verify`.

## Tecnologias utilizadas

- PHP
- MySQL
- PDO para la conexion a base de datos
- Sesiones de PHP
- Tailwind CSS desde CDN
- XAMPP como entorno local sugerido

## Estructura del proyecto

- `register.php`: formulario y logica de registro de usuarios.
- `login.php`: formulario y logica de inicio de sesion.
- `welcome.php`: pagina protegida que muestra el saludo al usuario autenticado.
- `logout.php`: destruye la sesion y redirige al login.
- `config/config-database.php`: configuracion de conexion PDO y arranque de sesion.
- `includes/header.php`: cabecera HTML comun y carga de estilos.
- `includes/footer.php`: cierre de la estructura HTML.
- `resources/script.sql`: script SQL para crear la tabla `usuario`.

## Base de datos

El proyecto usa una base de datos MySQL llamada `utn_database` y una tabla `usuario` con los siguientes campos principales:

- `id`
- `nombre`
- `apellido`
- `dni`
- `email`
- `contrasenia`
- `fecha_registro`

Para preparar la base de datos, crear la base `utn_database` en MySQL e importar el archivo:

```sql
resources/script.sql
```

## Configuracion

La conexion se define en `config/config-database.php`:

```php
$host = 'localhost';
$dbname = 'utn_database';
$username = 'root';
$password = '';
```

Si tu entorno usa otro usuario, contrasena o nombre de base de datos, modifica esos valores antes de ejecutar la aplicacion.

## Como ejecutar el proyecto

1. Copiar o mantener la carpeta del proyecto dentro de `htdocs` de XAMPP.
2. Iniciar Apache y MySQL desde el panel de XAMPP.
3. Crear la base de datos `utn_database`.
4. Importar `resources/script.sql` en esa base de datos.
5. Abrir en el navegador:

```text
http://localhost/registro-project/register.php
```

Tambien se puede acceder directamente al login desde:

```text
http://localhost/registro-project/login.php
```

## Flujo de uso

1. El usuario se registra desde `register.php`.
2. Luego inicia sesion desde `login.php`.
3. Si las credenciales son correctas, se guarda la informacion del usuario en la sesion.
4. El sistema redirige a `welcome.php`.
5. Al cerrar sesion, `logout.php` destruye la sesion y vuelve al login.
