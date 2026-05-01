<?php
/**
 * Vista: Listar Clientes — MotoTaller v2
 * @package MotoTaller
 */
$mensaje = null;
if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    unset($_SESSION['mensaje']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoTaller – Clientes</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="public/css/estilos.css">
</head>
<body>
<div class="app-shell">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar__brand">
            <div class="brand-mark">MT</div>
            <div>
                <h2>MotoTaller</h2>
                <p>Panel de Gestión</p>
            </div>
        </div>
        <nav class="sidebar__nav">
            <a href="index.php" class="active">👥 Clientes</a>
            <a href="#">🏍️ Motocicletas</a>
            <a href="#">🔧 Servicios</a>
            <a href="#">📋 Órdenes</a>
            <a href="#">📊 Reportes</a>
        </nav>
    </aside>

    <!-- CONTENIDO -->
    <main class="content">

        <!-- Cabecera -->
        <div class="page-header">
            <div>
                <span class="eyebrow">Módulo activo</span>
                <h1>Gestión de Clientes</h1>
                <p>Registra, consulta y administra los clientes del taller.</p>
            </div>
            <button class="btn btn-primary" onclick="toggleFormulario()">➕ Nuevo Cliente</button>
        </div>

        <!-- Mensaje flash -->
        <?php if ($mensaje): ?>
            <div id="alerta" style="
                padding:.9rem 1.2rem; border-radius:14px; margin-bottom:1.5rem;
                font-weight:600; display:flex; align-items:center; gap:.5rem;
                background:<?= $mensaje['tipo']==='exito' ? 'rgba(16,185,129,.15)' : 'rgba(239,68,68,.12)' ?>;
                color:<?= $mensaje['tipo']==='exito' ? '#059669' : '#dc2626' ?>;
                border-left:4px solid <?= $mensaje['tipo']==='exito' ? '#10b981' : '#ef4444' ?>;">
                <?= $mensaje['tipo']==='exito' ? '✅' : '❌' ?> <?= $mensaje['texto'] ?>
            </div>
        <?php endif; ?>

        <!-- Formulario crear (oculto por defecto) -->
        <div class="panel-card form-card" id="formPanel" style="margin-bottom:1.5rem; display:none;">
            <div class="panel-card__header" style="margin-bottom:1.25rem;">
                <div>
                    <span class="eyebrow">Formulario</span>
                    <h2>Registrar Nuevo Cliente</h2>
                </div>
                <button class="btn btn-secondary" onclick="toggleFormulario()">✕ Cerrar</button>
            </div>
            <form action="index.php?accion=crear" method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nombre">Nombre completo</label>
                        <input type="text" id="nombre" name="nombre" placeholder="Ej: Carlos Ramírez" maxlength="100" required>
                    </div>
                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono" placeholder="Ej: 3101234567" maxlength="20" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Correo electrónico</label>
                        <input type="email" id="email" name="email" placeholder="Ej: cliente@correo.com" maxlength="100" required>
                    </div>
                    <div class="form-group">
                        <label for="direccion">Dirección</label>
                        <input type="text" id="direccion" name="direccion" placeholder="Ej: Calle 10 # 5-20, Bogotá" maxlength="200" required>
                    </div>
                </div>
                <div class="form-actions" style="margin-top:1.25rem;">
                    <button type="reset" class="btn btn-secondary">🔄 Limpiar</button>
                    <button type="submit" class="btn btn-primary">💾 Guardar Cliente</button>
                </div>
            </form>
        </div>

        <!-- Stats -->
        <div class="stats-grid" style="margin-bottom:1.5rem;">
            <div class="stat-card">
                <span class="eyebrow">Total</span>
                <strong><?= count($clientes) ?></strong>
                <span class="stat-card__label">Clientes registrados</span>
            </div>
            <div class="stat-card">
                <span class="eyebrow">Último registro</span>
                <strong style="font-size:1.2rem;"><?= !empty($clientes) ? $clientes[0]['fecha_registro'] : '—' ?></strong>
                <span class="stat-card__label">Fecha más reciente</span>
            </div>
            <div class="stat-card panel-card--accent">
                <span class="eyebrow" style="color:#fff;opacity:.8;">Estado</span>
                <strong style="color:#fff;font-size:1.5rem;">✓ Activo</strong>
                <span class="stat-card__label" style="color:#fff;opacity:.8;">Módulo Clientes</span>
            </div>
        </div>

        <!-- Tabla -->
        <div class="panel-card">
            <div class="panel-card__header" style="margin-bottom:1rem;">
                <div>
                    <span class="eyebrow">Directorio</span>
                    <h2>Clientes Registrados</h2>
                </div>
                <span class="badge"><?= count($clientes) ?> registros</span>
            </div>

            <?php if (empty($clientes)): ?>
                <p style="text-align:center;color:var(--muted);padding:2.5rem 0;">
                    No hay clientes registrados. ¡Agrega el primero!
                </p>
            <?php else: ?>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nombre</th>
                                <th>Teléfono</th>
                                <th>Email</th>
                                <th>Dirección</th>
                                <th>Registro</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($clientes as $i => $c): ?>
                                <tr>
                                    <td data-label="#"><?= $i + 1 ?></td>
                                    <td data-label="Nombre"><strong><?= htmlspecialchars($c['nombre']) ?></strong></td>
                                    <td data-label="Teléfono"><span class="status-pill"><?= htmlspecialchars($c['telefono']) ?></span></td>
                                    <td data-label="Email"><?= htmlspecialchars($c['email']) ?></td>
                                    <td data-label="Dirección"><?= htmlspecialchars($c['direccion']) ?></td>
                                    <td data-label="Registro"><span class="status-pill status-pill--success"><?= $c['fecha_registro'] ?></span></td>
                                    <td data-label="Acciones">
                                        <div style="display:flex;gap:.5rem;flex-wrap:wrap;">
                                            <a href="index.php?accion=editar&id=<?= $c['id'] ?>"
                                               class="btn btn-secondary" style="min-height:36px;padding:.45rem .85rem;font-size:.84rem;">
                                                ✏️ Editar
                                            </a>
                                            <a href="index.php?accion=eliminar&id=<?= $c['id'] ?>"
                                               class="btn" style="min-height:36px;padding:.45rem .85rem;font-size:.84rem;background:rgba(239,68,68,.12);color:#dc2626;"
                                               onclick="return confirmarEliminar('<?= htmlspecialchars($c['nombre']) ?>')">
                                                🗑️ Eliminar
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <p style="text-align:center;color:var(--muted);font-size:.8rem;margin-top:2rem;">
            MotoTaller © 2025 — Evidencia GA7-220501096-AA2-EV01 — SENA ADSO
        </p>
    </main>
</div>

<script>
    function toggleFormulario() {
        const panel = document.getElementById('formPanel');
        panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
        if (panel.style.display === 'block') panel.scrollIntoView({ behavior: 'smooth' });
    }
    function confirmarEliminar(nombre) {
        return confirm('⚠️ ¿Eliminar al cliente:\n"' + nombre + '"?\n\nEsta acción no se puede deshacer.');
    }
    const alerta = document.getElementById('alerta');
    if (alerta) setTimeout(() => { alerta.style.transition='opacity .5s'; alerta.style.opacity='0'; setTimeout(()=>alerta.remove(),500); }, 4000);
</script>
</body>
</html>
