<?php
/**
 * Modelo: Cliente
 *
 * Representa la entidad "Cliente" en el sistema MotoTaller.
 * Contiene todas las propiedades y métodos CRUD para interactuar
 * con la tabla `clientes` en la base de datos.
 *
 * En el patrón MVC, el Modelo es responsable ÚNICAMENTE de:
 * - Definir la estructura de los datos.
 * - Ejecutar operaciones sobre la base de datos.
 * - NO debe contener lógica de presentación (eso es la Vista).
 *
 * Analogía mecánica: el Modelo es como la ficha técnica de la moto;
 * contiene todos los datos y el historial, pero no "muestra" nada.
 *
 * @package    MotoTaller
 * @subpackage Models
 */

require_once __DIR__ . '/../config/database.php';

class Cliente
{
    // ============================================================
    // Propiedades (camelCase según estándar del proyecto)
    // ============================================================

    /** @var int|null Identificador único del cliente */
    private ?int $id;

    /** @var string Nombre completo del cliente */
    private string $nombre;

    /** @var string Número de teléfono de contacto */
    private string $telefono;

    /** @var string Dirección física del cliente */
    private string $direccion;

    /** @var string Correo electrónico del cliente */
    private string $email;

    /** @var PDO Conexión activa a la base de datos */
    private PDO $db;

    // ============================================================
    // Constructor
    // ============================================================

    /**
     * Inicializa el modelo y obtiene la conexión a la BD.
     *
     * @param int|null $id        ID del cliente (null para nuevos registros)
     * @param string   $nombre    Nombre del cliente
     * @param string   $telefono  Teléfono del cliente
     * @param string   $direccion Dirección del cliente
     * @param string   $email     Email del cliente
     */
    public function __construct(
        ?int   $id = null,
        string $nombre = '',
        string $telefono = '',
        string $direccion = '',
        string $email = ''
    ) {
        $this->id        = $id;
        $this->nombre    = $nombre;
        $this->telefono  = $telefono;
        $this->direccion = $direccion;
        $this->email     = $email;
        $this->db        = Database::getInstance()->getConnection();
    }

    // ============================================================
    // Getters y Setters
    // ============================================================

    public function getId(): ?int       { return $this->id; }
    public function getNombre(): string { return $this->nombre; }
    public function getTelefono(): string { return $this->telefono; }
    public function getDireccion(): string { return $this->direccion; }
    public function getEmail(): string  { return $this->email; }

    public function setNombre(string $nombre): void    { $this->nombre = $nombre; }
    public function setTelefono(string $telefono): void { $this->telefono = $telefono; }
    public function setDireccion(string $direccion): void { $this->direccion = $direccion; }
    public function setEmail(string $email): void      { $this->email = $email; }

    // ============================================================
    // Métodos CRUD
    // ============================================================

    /**
     * CREATE — Inserta un nuevo cliente en la base de datos.
     *
     * Usa sentencias preparadas (bindParam) para evitar
     * inyección SQL. Nunca concatenes variables directamente
     * en una consulta SQL.
     *
     * @return bool true si se creó correctamente, false si hubo error
     */
    public function crear(): bool
    {
        $sql = "INSERT INTO clientes (nombre, telefono, direccion, email)
                VALUES (:nombre, :telefono, :direccion, :email)";

        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':nombre',    $this->nombre,    PDO::PARAM_STR);
        $stmt->bindParam(':telefono',  $this->telefono,  PDO::PARAM_STR);
        $stmt->bindParam(':direccion', $this->direccion, PDO::PARAM_STR);
        $stmt->bindParam(':email',     $this->email,     PDO::PARAM_STR);

        return $stmt->execute();
    }

    /**
     * READ — Obtiene todos los clientes ordenados por nombre.
     *
     * @return array Lista de clientes como arrays asociativos
     */
    public function leer(): array
    {
        $sql  = "SELECT id, nombre, telefono, direccion, email,
                        DATE_FORMAT(fecha_registro, '%d/%m/%Y') AS fecha_registro
                 FROM clientes
                 ORDER BY nombre ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * READ ONE — Obtiene un cliente específico por su ID.
     *
     * @param  int        $id ID del cliente a buscar
     * @return array|null Datos del cliente o null si no existe
     */
    public function leerUno(int $id): ?array
    {
        $sql  = "SELECT * FROM clientes WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $resultado = $stmt->fetch();
        return $resultado !== false ? $resultado : null;
    }

    /**
     * UPDATE — Actualiza los datos de un cliente existente.
     *
     * @param  int  $id ID del cliente a actualizar
     * @return bool true si se actualizó, false si hubo error
     */
    public function actualizar(int $id): bool
    {
        $sql = "UPDATE clientes
                SET nombre    = :nombre,
                    telefono  = :telefono,
                    direccion = :direccion,
                    email     = :email
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':nombre',    $this->nombre,    PDO::PARAM_STR);
        $stmt->bindParam(':telefono',  $this->telefono,  PDO::PARAM_STR);
        $stmt->bindParam(':direccion', $this->direccion, PDO::PARAM_STR);
        $stmt->bindParam(':email',     $this->email,     PDO::PARAM_STR);
        $stmt->bindParam(':id',        $id,              PDO::PARAM_INT);

        return $stmt->execute();
    }

    /**
     * DELETE — Elimina un cliente de la base de datos por su ID.
     *
     * @param  int  $id ID del cliente a eliminar
     * @return bool true si se eliminó, false si hubo error
     */
    public function eliminar(int $id): bool
    {
        $sql  = "DELETE FROM clientes WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    /**
     * Verifica si un email ya está registrado por otro cliente.
     *
     * Útil para validar duplicados antes de crear o actualizar.
     *
     * @param  string   $email Email a verificar
     * @param  int|null $excluirId ID a excluir de la búsqueda (para updates)
     * @return bool true si el email ya existe
     */
    public function emailExiste(string $email, ?int $excluirId = null): bool
    {
        if ($excluirId !== null) {
            $sql  = "SELECT COUNT(*) FROM clientes WHERE email = :email AND id != :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':id',    $excluirId, PDO::PARAM_INT);
        } else {
            $sql  = "SELECT COUNT(*) FROM clientes WHERE email = :email";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        }

        $stmt->execute();
        return (int)$stmt->fetchColumn() > 0;
    }
}
