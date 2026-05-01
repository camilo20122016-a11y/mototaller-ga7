<?php
/**
 * Archivo de configuración y conexión a la base de datos.
 *
 * Utiliza PDO (PHP Data Objects) para establecer una conexión
 * segura con MySQL. PDO es el estándar recomendado porque:
 * - Protege contra inyección SQL mediante sentencias preparadas.
 * - Es compatible con múltiples motores de base de datos.
 * - Ofrece manejo de errores mediante excepciones.
 *
 * @package    MotoTaller
 * @subpackage Config
 */

// ============================================================
// Constantes de conexión (UPPER_SNAKE_CASE según estándar)
// ============================================================
define('DB_HOST',    'localhost');
define('DB_NAME',    'mototaller');
define('DB_USER',    'root');
define('DB_PASSWORD', '');          // En XAMPP, root no tiene contraseña por defecto
define('DB_CHARSET', 'utf8mb4');

/**
 * Clase Database
 *
 * Implementa el patrón Singleton para garantizar que exista
 * una sola instancia de conexión durante toda la ejecución.
 * (Como tener un solo "llave maestra" para el taller).
 */
class Database
{
    /** @var Database|null Instancia única de la clase */
    private static ?Database $instance = null;

    /** @var PDO Objeto de conexión PDO */
    private PDO $connection;

    /**
     * Constructor privado: impide crear instancias con "new Database()".
     * La conexión se establece aquí y solo aquí.
     */
    private function __construct()
    {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_NAME,
            DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // Lanza excepciones en errores
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,          // Devuelve arrays asociativos
            PDO::ATTR_EMULATE_PREPARES   => false,                     // Usa sentencias preparadas reales
        ];

        try {
            $this->connection = new PDO($dsn, DB_USER, DB_PASSWORD, $options);
        } catch (PDOException $e) {
            // En producción, nunca mostrar el mensaje real al usuario
            error_log('Error de conexión BD: ' . $e->getMessage());
            die('Error interno del servidor. Contacte al administrador.');
        }
    }

    /**
     * Obtiene la instancia única de Database (Singleton).
     *
     * @return Database
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Devuelve el objeto PDO para ejecutar consultas.
     *
     * @return PDO
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
