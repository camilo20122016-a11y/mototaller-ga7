<?php
/**
 * Punto de entrada principal: index.php
 *
 * Este archivo actúa como el enrutador del módulo de Clientes.
 * Determina qué acción ejecutar según el parámetro 'accion'
 * recibido por GET, y luego carga la vista correspondiente.
 *
 * Flujo general:
 * 1. Usuario hace clic o envía formulario → llega aquí.
 * 2. index.php lee la acción solicitada.
 * 3. Llama al Controlador para procesar.
 * 4. Carga la Vista con los datos resultantes.
 *
 * @package MotoTaller
 */

session_start();

require_once __DIR__ . '/controllers/ClienteController.php';

// Instanciar el controlador
$controller = new ClienteController();

// Leer la acción solicitada (por defecto: listar)
$accion = $_GET['accion'] ?? 'listar';

// ============================================================
// Enrutamiento de acciones
// ============================================================
switch ($accion) {

    case 'crear':
        // Procesa el formulario de creación (POST)
        $controller->crearCliente();
        break;

    case 'editar':
        // Muestra el formulario pre-llenado para editar
        $id      = (int) ($_GET['id'] ?? 0);
        $cliente = $controller->obtenerCliente($id);
        $clientes = $controller->listarClientes();
        require_once __DIR__ . '/views/clientes/editar.php';
        break;

    case 'actualizar':
        // Procesa el formulario de actualización (POST)
        $controller->actualizarCliente();
        break;

    case 'eliminar':
        // Procesa la eliminación por ID (GET)
        $controller->eliminarCliente();
        break;

    case 'listar':
    default:
        // Muestra la lista de clientes (vista principal)
        $clientes = $controller->listarClientes();
        require_once __DIR__ . '/views/clientes/listar.php';
        break;
}
