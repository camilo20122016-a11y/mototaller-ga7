<?php
/**
 * Vista: Editar Cliente — MotoTaller v2
 * @package MotoTaller
 */
if (empty($cliente)) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoTaller – Editar Cliente</title>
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

        <div class="page-header">
            <div>
                <span class="eyebrow">Editando registro #<?= $cliente['id'] ?></span>
                <h1>Editar Cliente</h1>
                <p>Modifica los datos del cliente y guarda los cambios.</p>
            </div>
            <a href="index.php" class="btn btn-secondary">← Volver al listado</a>
        </div>

        <!-- Formulario de edición -->
        <div class="panel-card form-card">
            <div class="panel-card__header" style="margin-bottom:1.5rem;">
                <div>
                    <span class="eyebrow">Formulario</span>
                    <h2><?= htmlspecialchars($cliente['nombre']) ?></h2>
                </div>
                <span class="badge">ID: <?= $cliente['id'] ?></span>
            </div>

            <form action="index.php?accion=actualizar" method="POST">
                <input type="hidden" name="id" value="<?= $cliente['id'] ?>">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nombre">Nombre completo</label>
                        <input type="text" id="nombre" name="nombre"
                               value="<?= htmlspecialchars($cliente['nombre']) ?>"
                               maxlength="100" required>
                    </div>
                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono"
                               value="<?= htmlspecialchars($cliente['telefono']) ?>"
                               maxlength="20" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Correo electrónico</label>
                        <input type="email" id="email" name="email"
                               value="<?= htmlspecialchars($cliente['email']) ?>"
                               maxlength="100" required>
                    </div>
                    <div class="form-group">
                        <label for="direccion">Dirección</label>
                        <input type="text" id="direccion" name="direccion"
                               value="<?= htmlspecialchars($cliente['direccion']) ?>"
                               maxlength="200" required>
                    </div>
                </div>
                <div class="form-actions" style="margin-top:1.25rem;">
                    <a href="index.php" class="btn btn-secondary">❌ Cancelar</a>
                    <button type="submit" class="btn btn-primary">💾 Guardar Cambios</button>
                </div>
            </form>
        </div>

        <!-- Tabla resumen -->
        <div class="panel-card" style="margin-top:1.5rem;">
            <div class="panel-card__header" style="margin-bottom:1rem;">
                <div>
                    <span class="eyebrow">Referencia</span>
                    <h2>Todos los Clientes</h2>
                </div>
                <span class="badge"><?= count($clientes) ?> registros</span>
            </div>
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientes as $i => $c): ?>
                            <tr <?= $c['id'] === $cliente['id'] ? 'style="background:#eef4ff;"' : '' ?>>
                                <td><?= $i + 1 ?></td>
                                <td><strong><?= htmlspecialchars($c['nombre']) ?></strong></td>
                                <td><span class="status-pill"><?= htmlspecialchars($c['telefono']) ?></span></td>
                                <td><?= htmlspecialchars($c['email']) ?></td>
                                <td>
                                    <div style="display:flex;gap:.5rem;">
                                        <a href="index.php?accion=editar&id=<?= $c['id'] ?>"
                                           class="btn btn-secondary" style="min-height:34px;padding:.4rem .8rem;font-size:.82rem;">
                                            ✏️ Editar
                                        </a>
                                        <a href="index.php?accion=eliminar&id=<?= $c['id'] ?>"
                                           class="btn" style="min-height:34px;padding:.4rem .8rem;font-size:.82rem;background:rgba(239,68,68,.12);color:#dc2626;"
                                           onclick="return confirm('¿Eliminar a <?= htmlspecialchars($c['nombre']) ?>?')">
                                            🗑️
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <p style="text-align:center;color:var(--muted);font-size:.8rem;margin-top:2rem;">
            MotoTaller © 2025 — Evidencia GA7-220501096-AA2-EV01 — SENA ADSO
        </p>
    </main>
</div>
</body>
</html>
