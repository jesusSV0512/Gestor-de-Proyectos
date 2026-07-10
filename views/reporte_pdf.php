<?php
/**
 * Vista HTML para Dompdf
 * @var array  $proyectos  
 * @var array  $stats       
 */

$totalProyectos = count($proyectos);
$labelEstado = [
    'PLANIFICACION' => 'Planificación',
    'EN_PROGRESO'   => 'En Progreso',
    'EN_PAUSA'      => 'En Pausa',
    'COMPLETADO'    => 'Completado',
    'CANCELADO'     => 'Cancelado',
];
$coloresEstado = [
    'PLANIFICACION' => ['bg' => '#dbeafe', 'text' => '#1d4ed8'],
    'EN_PROGRESO'   => ['bg' => '#dcfce7', 'text' => '#15803d'],
    'EN_PAUSA'      => ['bg' => '#fef9c3', 'text' => '#854d0e'],
    'COMPLETADO'    => ['bg' => '#ede9fe', 'text' => '#6d28d9'],
    'CANCELADO'     => ['bg' => '#fee2e2', 'text' => '#b91c1c'],
];

function fmtFecha($f) {
    if (!$f) return '—';
    $ts = strtotime($f);
    return $ts ? date('d/m/Y', $ts) : '—';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: DejaVu Sans, Arial, sans-serif;
        font-size: 11px;
        color: #0f172a;
        background: #ffffff;
        line-height: 1.5;
    }

    /* ── ENCABEZADO ── */
    .header {
        background: #ffffff;
        padding: 0;
        margin-bottom: 0;
        border-bottom: 1px solid #e2e8f0;
    }
    .header-inner {
        padding: 18px 30px 16px;
    }
    .header-bar {
        height: 4px;
        background: linear-gradient(90deg, #2563eb 0%, #7c3aed 60%, #06b6d4 100%);
    }
    .company-name {
        font-size: 20px;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.03em;
    }
    .company-name span { color: #2563eb; }
    .company-sub {
        font-size: 8.5px;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.14em;
        margin-top: 3px;
    }
    .doc-label {
        font-size: 8px;
        font-weight: 700;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #2563eb;
        margin-bottom: 4px;
    }
    .doc-title {
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
    }
    .doc-date {
        font-size: 9px;
        color: #94a3b8;
        margin-top: 3px;
    }

    /* ── CUERPO ── */
    .body {
        padding: 24px 30px;
    }

    /* ── SECCIÓN ── */
    .section-title {
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #2563eb;
        border-left: 3px solid #2563eb;
        padding-left: 8px;
        margin-bottom: 12px;
        margin-top: 24px;
    }

    /* ── TARJETAS DE ESTADÍSTICAS ── */
    .stats-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 6px;
        margin-bottom: 6px;
    }
    .stat-cell {
        width: 20%;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 10px 8px;
        text-align: center;
        background: #f8fafc;
    }
    .stat-cell .s-num {
        font-size: 22px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1;
    }
    .stat-cell .s-lbl {
        font-size: 8px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #64748b;
        margin-top: 4px;
    }
    .stat-cell.s-plan  { border-top: 3px solid #2563eb; }
    .stat-cell.s-prog  { border-top: 3px solid #16a34a; }
    .stat-cell.s-pausa { border-top: 3px solid #ca8a04; }
    .stat-cell.s-done  { border-top: 3px solid #7c3aed; }
    .stat-cell.s-cancel{ border-top: 3px solid #dc2626; }
    .stat-cell.s-plan  .s-num { color: #2563eb; }
    .stat-cell.s-prog  .s-num { color: #16a34a; }
    .stat-cell.s-pausa .s-num { color: #ca8a04; }
    .stat-cell.s-done  .s-num { color: #7c3aed; }
    .stat-cell.s-cancel .s-num { color: #dc2626; }

    /* Total card */
    .total-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #2563eb;
        border-radius: 6px;
        padding: 0;
        margin-bottom: 20px;
        width: 100%;
    }
    .total-card td {
        padding: 12px 20px;
    }
    .t-label {
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: #475569;
    }
    .t-num {
        font-size: 26px;
        font-weight: 700;
        color: #2563eb;
    }
    .t-sub {
        font-size: 9px;
        color: #94a3b8;
    }

    /* ── TABLA DE PROYECTOS ── */
    .projects-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 8px;
    }
    .projects-table thead tr {
        background: #f1f5f9;
    }
    .projects-table th {
        padding: 9px 10px;
        text-align: left;
        font-size: 8.5px;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #475569;
        border: none;
        border-bottom: 2px solid #2563eb;
    }
    .projects-table td {
        padding: 9px 10px;
        font-size: 10px;
        color: #1e293b;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .projects-table tbody tr:nth-child(even) td {
        background: #f8fafc;
    }
    .projects-table tbody tr:last-child td {
        border-bottom: none;
    }
    .col-id    { width: 4%;  color: #94a3b8 !important; font-size: 9px !important; }
    .col-name  { width: 26%; font-weight: 600; color: #0f172a !important; }
    .col-cli   { width: 20%; }
    .col-resp  { width: 16%; }
    .col-date  { width: 10%; color: #64748b !important; font-size: 9.5px !important; }
    .col-state { width: 14%; }

    /* Badge de estado */
    .estado-badge {
        display: inline-block;
        padding: 2px 7px;
        border-radius: 10px;
        font-size: 8px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    /* ── PIE DE PÁGINA ── */
    .footer {
        margin-top: 32px;
        width: 100%;
        border-collapse: collapse;
    }
    .footer td {
        border-top: 1px solid #e2e8f0;
        padding-top: 10px;
    }
    .footer-left {
        font-size: 8px;
        color: #94a3b8;
        line-height: 1.6;
    }
    .footer-right {
        text-align: right;
        font-size: 8px;
        color: #94a3b8;
        line-height: 1.6;
    }

    /* ── NOTA ── */
    .nota {
        margin-top: 16px;
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        border-left: 3px solid #0ea5e9;
        border-radius: 4px;
        padding: 8px 12px;
        font-size: 9px;
        color: #0369a1;
    }
</style>
</head>
<body>

<!-- Encabezado -->
<div class="header">
    <div class="header-bar"></div>
    <div class="header-inner">
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td style="width:55%; vertical-align:middle;">
                    <div class="company-name">Tecno<span>Soluciones</span> S.A.</div>
                    <div class="company-sub">Sistema de Gestión de Proyectos</div>
                </td>
                <td style="width:45%; vertical-align:middle; text-align:right;">
                    <div class="doc-label">Informe Oficial</div>
                    <div class="doc-title">Reporte Integral de Proyectos</div>
                    <div class="doc-date">Generado el <?php echo date('d \d\e F \d\e Y', strtotime('today')); ?></div>
                </td>
            </tr>
        </table>
    </div>
</div>

<!-- Cuerpo -->
<div class="body">

    <!-- Calculos  de totales -->
    <div class="section-title" style="margin-top:0;">Resumen Ejecutivo</div>

    <table class="total-card" width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td style="vertical-align:middle;">
                <div class="t-label">Total de Proyectos Registrados</div>
            </td>
            <td style="vertical-align:middle; text-align:right; width:160px;">
                <div class="t-sub">Datos al <?php echo date('d/m/Y'); ?></div>
            </td>
            <td style="vertical-align:middle; text-align:right; width:60px;">
                <div class="t-num"><?php echo $totalProyectos; ?></div>
            </td>
        </tr>
    </table>

    <!-- Estados -->
    <table class="stats-table">
        <tr>
            <td class="stat-cell s-plan">
                <div class="s-num"><?php echo $stats['PLANIFICACION']; ?></div>
                <div class="s-lbl">Planificación</div>
            </td>
            <td class="stat-cell s-prog">
                <div class="s-num"><?php echo $stats['EN_PROGRESO']; ?></div>
                <div class="s-lbl">En Progreso</div>
            </td>
            <td class="stat-cell s-pausa">
                <div class="s-num"><?php echo $stats['EN_PAUSA']; ?></div>
                <div class="s-lbl">En Pausa</div>
            </td>
            <td class="stat-cell s-done">
                <div class="s-num"><?php echo $stats['COMPLETADO']; ?></div>
                <div class="s-lbl">Completado</div>
            </td>
            <td class="stat-cell s-cancel">
                <div class="s-num"><?php echo $stats['CANCELADO']; ?></div>
                <div class="s-lbl">Cancelado</div>
            </td>
        </tr>
    </table>

    <!-- Tablas --->
    <div class="section-title">Detalle de Proyectos</div>

    <?php if (empty($proyectos)): ?>
    <div class="nota">No hay proyectos registrados en el sistema.</div>
    <?php else: ?>

    <table class="projects-table">
        <thead>
            <tr>
                <th class="col-id">#</th>
                <th class="col-name">Proyecto</th>
                <th class="col-cli">Cliente</th>
                <th class="col-resp">Responsable</th>
                <th class="col-date">Inicio</th>
                <th class="col-date">Fin Est.</th>
                <th class="col-state">Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($proyectos as $p):
                $est = trim($p['estado']);
                $colores = $coloresEstado[$est] ?? ['bg' => '#f1f5f9', 'text' => '#475569'];
                $label   = $labelEstado[$est]   ?? $est;
            ?>
            <tr>
                <td class="col-id"><?php echo $p['id_proyecto']; ?></td>
                <td class="col-name"><?php echo htmlspecialchars($p['nombre_proyecto']); ?></td>
                <td class="col-cli"><?php echo htmlspecialchars($p['cliente_nombre']); ?></td>
                <td class="col-resp"><?php echo htmlspecialchars($p['usuario_nombre']); ?></td>
                <td class="col-date"><?php echo fmtFecha($p['fecha_inicio']); ?></td>
                <td class="col-date"><?php echo fmtFecha($p['fecha_fin_estimada']); ?></td>
                <td class="col-state">
                    <span class="estado-badge"
                          style="background:<?php echo $colores['bg']; ?>;color:<?php echo $colores['text']; ?>;">
                        <?php echo $label; ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="nota" style="margin-top:14px;">
        Este reporte incluye <strong><?php echo $totalProyectos; ?></strong> proyecto<?php echo $totalProyectos != 1 ? 's' : ''; ?> registrado<?php echo $totalProyectos != 1 ? 's' : ''; ?> en el sistema al momento de su generación.
    </div>

    <?php endif; ?>


</div>
</body>
</html>