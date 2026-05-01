<?php
/**
 * Controlador: ClienteController
 *
 * Es el intermediario entre la Vista y el Modelo.
 * Su única responsabilidad es:
 * 1. Recibir las peticiones del usuario (desde la Vista).
 * 2. Validar y sanear los datos de entrada.
 * 3. Llamar al Modelo para ejecutar la operación.
 * 4. Redirigir al usuario con un mensaje de resultado.
 *
 * Analogía mecánica: el Controlador es como el técnico que
 * recibe la moto (datos), revisa qué tiene (valida), ejecuta
 * la reparación (llama al Modelo) y entrega el resultado.
 *
 * @package    MotoTaller
 * @subpackage Controllers
 */

require_once __DIR__ . '/../models/Cliente.php';

class ClienteController
{
    /** @var Cliente Instancia del modelo Cliente */
    private Cliente $clienteModel;

    /**
     * Constructor: inicializa el modelo.
     */
    public function __construct()
    {
        $this->clienteModel = new Cliente();
    }

    // ============================================================
    // Métodos de acción (corresponden a operaciones CRUD)
    // ============================================================

    /**
     * Maneja la creación de un nuevo cliente.
     * Recibe datos vía POST, valida y llama al modelo.
     *
     * @return void Redirige a la vista con mensaje de resultado
     */
    public function crearCliente(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('index.php', 'error', 'Método no permitido.');
            return;
        }

        // Sanear datos de entrada (nunca confíes en lo que llega del formulario)
        $nombre    = $this->sanear($_POST['nombre']    ?? '');
        $telefono  = $this->sanear($_POST['telefono']  ?? '');
        $direccion = $this->sanear($_POST['direccion'] ?? '');
        $email     = $this->sanear($_POST['email']     ?? '');

        // Validar campos obligatorios
        if (empty($nombre) || empty($telefono) || empty($direccion) || empty($email)) {
            $this->redirigir('index.php', 'error', 'Todos los campos son obligatorios.');
            return;
        }

        // Validar formato de email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->redirigir('index.php', 'error', 'El formato del correo electrónico no es válido.');
            return;
        }

        // Verificar si el email ya existe
        if ($this->clienteModel->emailExiste($email)) {
            $this->redirigir('index.php', 'error', 'El correo electrónico ya está registrado.');
            return;
        }

        // Crear instancia del modelo con los datos validados
        $cliente = new Cliente(null, $nombre, $telefono, $direccion, $email);

        if ($cliente->crear()) {
            $this->redirigir('index.php', 'exito', 'Cliente registrado exitosamente.');
        } else {
            $this->redirigir('index.php', 'error', 'Error al registrar el cliente.');
        }
    }

    /**
     * Obtiene todos los clientes para mostrar en la vista.
     *
     * @return array Lista de clientes
     */
    public function listarClientes(): array
    {
        return $this->clienteModel->leer();
    }

    /**
     * Obtiene un cliente específico para pre-llenar el formulario de edición.
     *
     * @param  int        $id ID del cliente
     * @return array|null Datos del cliente o null
     */
    public function obtenerCliente(int $id): ?array
    {
        return $this->clienteModel->leerUno($id);
    }

    /**
     * Maneja la actualización de un cliente existente.
     *
     * @return void Redirige con mensaje de resultado
     */
    public function actualizarCliente(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('index.php', 'error', 'Método no permitido.');
            return;
        }

        $id        = (int) ($_POST['id']        ?? 0);
        $nombre    = $this->sanear($_POST['nombre']    ?? '');
        $telefono  = $this->sanear($_POST['telefono']  ?? '');
        $direccion = $this->sanear($_POST['direccion'] ?? '');
        $email     = $this->sanear($_POST['email']     ?? '');

        if ($id <= 0) {
            $this->redirigir('index.php', 'error', 'ID de cliente inválido.');
            return;
        }

        if (empty($nombre) || empty($telefono) || empty($direccion) || empty($email)) {
            $this->redirigir('index.php', 'error', 'Todos los campos son obligatorios.');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->redirigir('index.php', 'error', 'El formato del correo electrónico no es válido.');
            return;
        }

        // Verificar si el email ya existe en OTRO cliente (excluir el actual)
        if ($this->clienteModel->emailExiste($email, $id)) {
            $this->redirigir('index.php', 'error', 'El correo ya está en uso por otro cliente.');
            return;
        }

        $cliente = new Cliente($id, $nombre, $telefono, $direccion, $email);

        if ($cliente->actualizar($id)) {
            $this->redirigir('index.php', 'exito', 'Cliente actualizado correctamente.');
        } else {
            $this->redirigir('index.php', 'error', 'Error al actualizar el cliente.');
        }
    }

    /**
     * Maneja la eliminación de un cliente.
     *
     * @return void Redirige con mensaje de resultado
     */
    public function eliminarCliente(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        if ($id <= 0) {
            $this->redirigir('index.php', 'error', 'ID de cliente inválido.');
            return;
        }

        if ($this->clienteModel->eliminar($id)) {
            $this->redirigir('index.php', 'exito', 'Cliente eliminado correctamente.');
        } else {
            $this->redirigir('index.php', 'error', 'Error al eliminar el cliente.');
        }
    }

    // ============================================================
    // Métodos auxiliares (privados)
    // ============================================================

    /**
     * Sanea una cadena de texto eliminando espacios y caracteres peligrosos.
     *
     * htmlspecialchars convierte caracteres como < > & en entidades HTML,
     * evitando ataques XSS (Cross-Site Scripting).
     *
     * @param  string $valor Valor a sanear
     * @return string Valor limpio y seguro
     */
    private function sanear(string $valor): string
    {
        return htmlspecialchars(strip_tags(trim($valor)), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Redirige al usuario a una URL con un mensaje de sesión.
     *
     * @param  string $url    URL de destino
     * @param  string $tipo   Tipo de mensaje: 'exito' o 'error'
     * @param  string $mensaje Texto del mensaje
     * @return void
     */
    private function redirigir(string $url, string $tipo, string $mensaje): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['mensaje'] = ['tipo' => $tipo, 'texto' => $mensaje];
        header("Location: $url");
        exit;
    }
}
