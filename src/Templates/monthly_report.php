<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reporte Mensual -
        <?= $meses[$mes] ?>
        <?= $anio ?>
    </title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11pt;
            color: #333;
            line-height: 1.4;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid #2563eb;
        }

        .header h1 {
            font-size: 24pt;
            color: #1e40af;
            margin-bottom: 5px;
        }

        .header h2 {
            font-size: 16pt;
            color: #64748b;
            font-weight: normal;
        }

        .header .date {
            font-size: 10pt;
            color: #94a3b8;
            margin-top: 5px;
        }

        .section {
            margin-bottom: 25px;
        }

        .section-title {
            background-color: #2563eb;
            color: white;
            padding: 8px 12px;
            font-size: 13pt;
            margin-bottom: 12px;
        }

        .stats-grid {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }

        .stat-box {
            display: table-cell;
            width: 25%;
            padding: 12px;
            text-align: center;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
        }

        .stat-value {
            font-size: 24pt;
            font-weight: bold;
            color: #2563eb;
        }

        .stat-label {
            font-size: 9pt;
            color: #64748b;
            margin-top: 3px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table th {
            background-color: #f1f5f9;
            color: #1e293b;
            padding: 8px;
            text-align: left;
            font-size: 10pt;
            border-bottom: 2px solid #cbd5e1;
        }

        table td {
            padding: 6px 8px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 9pt;
        }

        table tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 8pt;
            font-weight: bold;
        }

        .badge-success {
            background-color: #dcfce7;
            color: #166534;
        }

        .badge-warning {
            background-color: #fef3c7;
            color: #92400e;
        }

        .badge-danger {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .badge-info {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .footer {
            margin-top: 40px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 8pt;
            color: #94a3b8;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header">
        <h1>Taller Zambrano</h1>
        <h2>Reporte Mensual de Productividad</h2>
        <div class="date">
            <strong>
                <?= $meses[$mes] ?>
                <?= $anio ?>
            </strong> |
            Generado el
            <?= date('d/m/Y H:i') ?>
        </div>
    </div>

    <!-- Resumen Ejecutivo -->
    <div class="section">
        <div class="section-title">📊 Resumen Ejecutivo</div>
        <div class="stats-grid">
            <div class="stat-box">
                <div class="stat-value">
                    <?= $data['total_piezas'] ?>
                </div>
                <div class="stat-label">Total Piezas</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">
                    <?= count($data['ordenes']) ?>
                </div>
                <div class="stat-label">Órdenes Totales</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">
                    <?= $data['ordenes_completadas'] ?>
                </div>
                <div class="stat-label">Completadas</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">
                    <?= $data['maquinas_activas'] ?>
                </div>
                <div class="stat-label">Máquinas Activas</div>
            </div>
        </div>
    </div>

    <!-- Detalle de Órdenes -->
    <div class="section">
        <div class="section-title">📋 Órdenes del Mes</div>
        <?php if (empty($data['ordenes'])): ?>
            <p style="text-align: center; color: #94a3b8; padding: 20px;">
                No hay órdenes registradas para este mes
            </p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Tipo Pieza</th>
                        <th>Cantidad</th>
                        <th>Estado</th>
                        <th>Fecha Entrega</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['ordenes'] as $orden): ?>
                        <tr>
                            <td><strong>#
                                    <?= $orden['id_orden'] ?>
                                </strong></td>
                            <td>
                                <?= htmlspecialchars($orden['cliente_nombre'] ?? 'N/A') ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($orden['tipo_pieza'] ?? '-') ?>
                            </td>
                            <td>
                                <?= $orden['cantidad'] ?>
                            </td>
                            <td>
                                <?php
                                $badgeClass = 'badge-info';
                                if ($orden['estado'] === 'Completada')
                                    $badgeClass = 'badge-success';
                                elseif ($orden['estado'] === 'Pendiente')
                                    $badgeClass = 'badge-warning';
                                ?>
                                <span class="badge <?= $badgeClass ?>">
                                    <?= htmlspecialchars($orden['estado']) ?>
                                </span>
                            </td>
                            <td>
                                <?= $orden['fecha_entrega'] ? date('d/m/Y', strtotime($orden['fecha_entrega'])) : '-' ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <!-- Estado de Máquinas -->
    <div class="section">
        <div class="section-title">⚙️ Estado de Máquinas</div>
        <div class="stats-grid" style="margin-bottom: 15px;">
            <div class="stat-box">
                <div class="stat-value" style="color: #10b981;">
                    <?= $data['maquinas_activas'] ?>
                </div>
                <div class="stat-label">Activas</div>
            </div>
            <div class="stat-box">
                <div class="stat-value" style="color: #f59e0b;">
                    <?= $data['maquinas_inactivas'] ?>
                </div>
                <div class="stat-label">Inactivas</div>
            </div>
            <div class="stat-box">
                <div class="stat-value" style="color: #ef4444;">
                    <?= $data['maquinas_mantenimiento'] ?>
                </div>
                <div class="stat-label">Mantenimiento</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">
                    <?= count($data['maquinas']) ?>
                </div>
                <div class="stat-label">Total</div>
            </div>
        </div>

        <?php if (!empty($data['maquinas'])): ?>
            <table>
                <thead>
                    <tr>
                        <th>Máquina</th>
                        <th>Tipo</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['maquinas'] as $maquina): ?>
                        <tr>
                            <td><strong>
                                    <?= htmlspecialchars($maquina['nombre']) ?>
                                </strong></td>
                            <td>
                                <?= htmlspecialchars($maquina['tipo'] ?? 'Sin especificar') ?>
                            </td>
                            <td>
                                <?php
                                $badgeClass = 'badge-warning';
                                if ($maquina['estado'] === 'Activo')
                                    $badgeClass = 'badge-success';
                                elseif ($maquina['estado'] === 'En Mantenimiento')
                                    $badgeClass = 'badge-danger';
                                ?>
                                <span class="badge <?= $badgeClass ?>">
                                    <?= htmlspecialchars($maquina['estado']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Taller Zambrano - Sistema de Gestión de Producción</p>
        <p>Este reporte fue generado automáticamente el
            <?= date('d/m/Y \a \l\a\s H:i') ?>
        </p>
    </div>
</body>

</html>