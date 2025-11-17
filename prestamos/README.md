Versión del Documento: 1.0
Fecha: 16 de noviembre de 2025
Herramienta de Gestión: phpMyAdmin (versión 5.2.1)
Servidor de Base de Datos: MariaDB 10.4.32
Versión de PHP: 8.2.12
Este archivo implementa el flujo básico de autenticación de usuarios usando una clase llamada Inicio_sesion. Maneja la recepción del formulario de login, valida credenciales y redirige o muestra mensajes acorde al resultado.

Requerimientos
Archivo funciones/funciones.php que contiene la definición de la clase Inicio_sesion con métodos InicioSesion() y IdUsuario().

Soporte para sesiones PHP activo (session_start() debe haberse llamado previamente o usarse en este archivo si no).

Funcionalidad principal
Carga de clases y configuración

php
require_once 'funciones/funciones.php';
$iniciosesion = new Inicio_sesion();
Incluye las funciones necesarias para gestionar el inicio de sesión.

Crea una instancia de Inicio_sesion para usar sus métodos.

Procesamiento del formulario

if(isset($_POST['submit'])) {
    $result = $iniciosesion->InicioSesion($_POST['usuario_correo'], $_POST['password']);
    // manejo según resultado...
}
Detecta el envío del formulario por método POST.

Llama al método InicioSesion pasado el usuario y la contraseña.

El método devuelve un código que indica el estado del inicio de sesión.

Manejo de resultados

1: Inicio de sesión correcto.

Se establece variable de sesión iniciosesion a true.

Se guarda el id de usuario en sesión.

Se redirige a home.php.

10: Contraseña incorrecta.

Se muestra alerta con mensaje "Contraseña Incorrecta".

100: Usuario no registrado.

Se muestra alerta con mensaje indicando que el usuario no está registrado, mostrando el correo ingresado.

Formulario de inicio de sesión

Campos:

usuario_correo: Texto para el nombre de usuario o correo.

password: Campo para la contraseña.

Botón para enviar formulario.

Enlace para acceder al registro de usuario (registro.html).

Diseño básico con html y estilos externos (archivo CSS css/style.css).

Comentarios adicionales
El uso de JavaScript alert() para mostrar mensajes es funcional pero básico. Se puede mejorar con mensajes embebidos en la página.

La sesión debe iniciarse con session_start() en algún punto antes de usar variables $_SESSION.

Se recomienda validar y sanitizar las entradas recibidas para evitar vulnerabilidades XSS o inyección.

La clase Inicio_sesion debería implementar internamente mecanismos seguros para verificación de contraseña ( password hashing).



1. Inclusión de funciones y manejo de usuario
php
require 'funciones/funciones.php';
Se importa un archivo con funciones necesarias, presumiblemente con la clase select y otros métodos esenciales.

php
$select = new select();
if (isset($_SESSION['id'])) {
    $user = $select->SelectuserByUser($_SESSION['id']);
} else {
    header('Location: ../index.php');
    exit();
}
Se crea una instancia de la clase select para operaciones relacionadas con usuarios.

Se verifica si la variable de sesión id existe, es decir, si el usuario está logueado.

Si está logueado, se obtiene y almacena la información del usuario mediante el método SelectuserByUser.

Si no hay sesión activa, el usuario es redirigido a la página principal (index.php) para evitar acceso no autorizado.

2. Procesamiento del formulario (registro de préstamos)
php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // ... Código de validaciones etc.
    
    if (empty($errores)) {
        $prestamo = new Prestamo($conn);
        $prestamo->id_libro = $id_libro;
        $prestamo->nombre_usuario = $nombre_usuario;
        $prestamo->fecha_prestamo = $fecha_prestamo;
        $prestamo->fecha_devolucion = $fecha_devolucion;

        if ($prestamo->crear()) {
            // Redireccionar a prestamos.php luego de guardar
            header("Location: index.php");
            exit();
        } else {
            $errores[] = "Error al registrar el préstamo.";
        }
    }
}
Se comprueba si el método de petición es POST, señalando que se envió un formulario.

Dentro del bloque POST se esperan validaciones de datos (no incluidas aquí) que agregan errores al array $errores.

Si no hay errores (empty($errores)), se instancia la clase Prestamo pasando la conexión $conn.

Se asignan los datos recibidos (id de libro, nombre de usuario y fechas) a las propiedades del objeto Prestamo.

Se invoca el método crear() para insertar este préstamo en la base de datos.

Si la inserción es exitosa, se redirige a index.php para evitar resubmission y mostrar el listado actualizado.

Si falla la inserción, se agrega un mensaje de error al array $errores para mostrar al usuario.

3. Código HTML básico para navegación

Enlaces de navegación para:

Cerrar sesión del usuario.

Administrar libros.

Registrar o gestionar préstamos.

Administrar autores.

Estos enlaces sugieren que la aplicación está organizada en módulos para diferentes funciones del sistema bibliotecario.

Consideraciones y recomendaciones
Asegurarse de que la sesión PHP esté iniciada (session_start()).

El bloque //... Código de validaciones etc. debe incluir validación y saneamiento de datos obligatorios.

Controlar la gestión y despliegue de errores al usuario, no solo guardarlos en un array.

Garantizar que $conn sea la conexión válida a la base de datos en todo momento antes de usarla.

/**
 * Clase Database
 * 
 * Esta clase administra la conexión a una base de datos MySQL usando PDO.
 * Define los parámetros de conexión y provee un método para establecer la conexión.
 */
class Database 
    /**
     * @var string $host Dirección del servidor de base datos (por defecto 'localhost')
     */
    private $host = 'localhost';

    /**
     * @var string $db_name Nombre de la base de datos a conectar ('sistema_biblioteca')
     */
    private $db_name = 'sistema_biblioteca';

    /**
     * @var string $username Usuario para la conexión a la base de datos ('root')
     */
    private $username = 'root';

    /**
     * @var string $password Contraseña del usuario para la base de datos (vacía)
     */
    private $password = '';

    /**
     * @var PDO|null $conn Instancia de la conexión PDO o null si no está conectada
     */
    public $conn;

    /**
     * Establece la conexión con la base de datos usando PDO
     * 
     * Intenta crear una nueva instancia PDO con los parámetros configurados y
     * configurar el modo de error para lanzar excepciones. En caso de error,
     * captura la excepción y muestra el mensaje.
     *
     * @return PDO|null Retorna la conexión PDO o null si falla
     */

     El script define una clase Autor que se conecta a una base de datos para recuperar una lista de autores (con campos id, nombre y apellido). Luego, instancia la clase, ejecuta la consulta y genera una tabla HTML con los resultados. Incluye enlaces para editar y eliminar autores, con una confirmación de eliminación en JavaScript. Si la conexión falla, muestra un mensaje de error y detiene la ejecución.

Dependencias
Archivo Database.php: Debe existir y contener una clase Database con un método connect() que retorne una instancia de PDO para la conexión a la base de datos. Ejemplo básico:
Base de Datos: Debe tener una tabla autores con al menos las columnas id (clave primaria), nombre y apellido.
Entorno: Requiere PHP con extensión PDO habilitada (común en servidores web como Apache o Nginx).
Clase Autor
Descripción: Representa un autor y maneja operaciones de lectura desde la base de datos.
Propiedades:
$conn: Instancia privada de PDO para la conexión a la base de datos.
Método Constructor:
__construct($db): Recibe una conexión PDO y la asigna a $conn.
Método leer():
Descripción: Ejecuta una consulta SELECT para obtener todos los autores.
Consulta SQL: "SELECT id, nombre, apellido FROM autores".
Retorno: Un objeto PDOStatement preparado y ejecutado. No se obtienen los datos aquí; se deja para el código que lo use (usando fetch()).
Notas: No incluye manejo de errores explícito; depende de la configuración de PDO (ej. ERRMODE_EXCEPTION en Database.php).
Uso del Código (Lógica PHP)
Inclusión de Dependencias: require_once 'Database.php'; carga la clase Database.
Instanciación de Database: $db = new Database(); crea un objeto Database.
Conexión: $conn = $db->connect(); intenta conectar a la base de datos.
Si falla ($conn === null), imprime un mensaje de error y sale del script con exit;.
Instanciación de Autor: $autor = new Autor($conn); pasa la conexión a la clase Autor.
Ejecución de la Consulta: $stmt = $autor->leer(); obtiene el PDOStatement con los resultados.
Nota: El código no cierra la conexión explícitamente; PDO la maneja automáticamente al final del script.
Tabla HTML y Salida
Estructura: Una tabla simple con borde (border="1"), encabezado y cuerpo.
Encabezado (<thead>): Columnas para ID, Nombre, Apellido y Acciones.
Cuerpo (<tbody>): Itera sobre los resultados usando while ($row = $stmt->fetch(PDO::FETCH_ASSOC)).
Columnas:
ID: Muestra $row['id'].
Nombre: Muestra $row['nombre'] con htmlspecialchars() para escapar caracteres HTML y prevenir XSS.
Apellido: Muestra $row['apellido'] con htmlspecialchars() por la misma razón.
Acciones: Enlaces para editar (autor_form.php?id=...) y eliminar (autor_eliminar.php?id=...), con una confirmación JavaScript (onclick="return confirm(...)") para evitar eliminaciones accidentales.
Notas de Seguridad:
htmlspecialchars() protege contra inyección de HTML/JavaScript en los datos mostrados.
La confirmación en eliminar previene acciones no intencionales, pero no es infalible (debería validarse en el servidor).
Los enlaces asumen que existen páginas autor_form.php y autor_eliminar.php para manejar ediciones y eliminaciones.
Posibles Errores y Mejoras
Errores Comunes:
Si Database.php no existe o falla, el script se detiene.
Si la tabla autores no existe o las columnas no coinciden, PDO lanzará una excepción (dependiendo de la configuración).
"Defininida" en el comentario es un error tipográfico; debería ser "Definida".

el home

El código inicia incluyendo funciones y clases necesarias.

Verifica que el usuario esté autenticado mediante sesión, si no, lo redirige a login.

Cuando se envía un formulario con método POST, valida y procesa el préstamo de un libro.

Si la creación del préstamo es exitosa, redirige a la página principal; si no, muestra un error.

Finalmente muestra enlaces para cerrar sesión y navegar por secciones relacionadas con libros, préstamos y autores

Descripción general
Este script PHP implementa funcionalidades básicas para gestionar préstamos de libros en una biblioteca. Utiliza una conexión a base de datos a través de una clase Database (excluida aquí) para manejar información sobre libros, usuarios y préstamos.

El código ofrece:

Funciones para obtener listas de libros, usuarios y préstamos.

Un formulario HTML para registrar nuevos préstamos.

La lógica para procesar la inserción de registros de préstamos en la base de datos.

Un esqueleto de tabla para mostrar préstamos (pendiente completar con datos).

Un script JS para eliminar préstamos mediante petición al servidor.

Se incluye la clase Database para establecer una conexión PDO.

La conexión resultante se almacena en $conn para usarla en consultas.

Funciones
obtenerLibros($conn)
Consulta y devuelve un array asociativo con todos los títulos de libros en la tabla libros.

Retorna resultado de $stmt->fetchAll(PDO::FETCH_ASSOC).

obtenerUsuarios($conn)
Consulta todos los usuarios de la tabla usuarios.

Ejecuta un ciclo para imprimir (con htmlspecialchars) sus nombres en pantalla (esto puede ser incorrecto si solo se quiere devolver datos).

Devuelve implícitamente null (no retorna resultados).

obtenerPrestamos($conn)
Intenta obtener datos agrupados de préstamos junto con los nombres de libros y usuarios mediante JOIN SQL.

Luego vuelve a hacer consulta para obtener usuarios y los imprime como en obtenerUsuarios.

No retorna resultados ni muestra los datos de préstamos.

Procesamiento del formulario para insertar un préstamo
Valida que la petición sea POST.

Obtiene datos enviados: id de libro, id usuario, fechas de préstamo y devolución, estado de devolución.

Inserta estos datos en la tabla prestamos.

Intenta ejecutar una consulta para obtener usuarios (aunque no se usa ese resultado).

Redirige automáticamente a home.php.

Generación del formulario HTML
Formulario con selectores para libro, usuario, fechas y estado.

Rellena las opciones de libros utilizando la función obtenerLibros.

Rellena las opciones de usuarios mediante la función obtenerUsuarios.

Botón para agregar nuevo préstamo.

Tabla para mostrar préstamos
Tiene la estructura HTML básica de tabla con encabezados, pero no llena las filas con datos dinámicos.

Podría completarse con datos devueltos por función obtenerPrestamos.

JavaScript para eliminar préstamos
Función eliminarPrestamo(id) que hace una petición POST a archivo externo para eliminar el préstamo por id.

Recarga la página tras eliminar con éxito o muestra mensaje de error.

Normalizacion en la base de datos 
Primera Forma Normal (1FN)

Todas las tablas cumplen 1FN, puesto que cada campo almacena un valor único, no repetido.

Segunda Forma Normal (2FN)
En libros, la clave principal parece ser id. Todos los campos (titulo, id_autor, año, isbn, disponible) dependen completamente de id.

En prestamos, la clave primaria probable es id. Los campos dependen de id.

En usuarios, clave primaria sería id_usuario, con todos atributos dependientes.

Tercera Forma Normal (3FN)

libros: El atributo id_autor es una referencia a un autor
usuarios: Atributos personales están juntos. No se ven dependencias transitivas.

prestamos: No hay atributos que dependan unos de otros más que la clave.

Se crea una tabla autores para info autor (nombre, apellido, etc.) y guardar solo el id_autor en libros para evitar duplicidad. Esto refuerza 3FN.

Evita almacenar campos repetidos, verifica que las tablas no contengan datos duplicados