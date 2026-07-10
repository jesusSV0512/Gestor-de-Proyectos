<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../models/Proyecto.php';

use Mpdf\Mpdf;

class ReporteController {
    public function generarPDF() {
        $modelo    = new Proyecto();
        $proyectos = $modelo->obtenerTodos();

        // ── Estadísticas por estado ──
        $stats = [
            'PLANIFICACION' => 0,
            'EN_PROGRESO'   => 0,
            'EN_PAUSA'      => 0,
            'COMPLETADO'    => 0,
            'CANCELADO'     => 0,
        ];
        foreach ($proyectos as $p) {
            $estado = trim($p['estado']);
            if (isset($stats[$estado])) {
                $stats[$estado]++;
            }
        }

        
        ob_start();
        include __DIR__ . '/../views/reporte_pdf.php';
        $html = ob_get_clean();

        // ── Generar PDF con Mpdf ──
        $mpdf = new Mpdf([
            'tempDir'       => __DIR__ . '/../tmp_pdf',
            'format'        => 'A4',
            'margin_top'    => 0,
            'margin_bottom' => 20,
            'margin_left'   => 0,
            'margin_right'  => 0,
        ]);

        $footerHtml = '
        <table width="100%" cellpadding="4" cellspacing="0" style="
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 8px;
            color: #94a3b8;
        ">
            <tr>
                <td width="50%" style="
                    text-align: left;
                    vertical-align: middle;
                    border-top: 1px solid #e2e8f0;
                    color: #94a3b8;
                ">TecnoSoluciones S.A. &mdash; Documento confidencial</td>
                <td width="50%" style="
                    text-align: right;
                    vertical-align: middle;
                    border-top: 1px solid #e2e8f0;
                    color: #94a3b8;
                ">P&aacute;g. {PAGENO} de {nbpg}</td>
            </tr>
        </table>';
        $mpdf->SetHTMLFooter($footerHtml);
        $mpdf->WriteHTML($html);
        $mpdf->Output('Reporte_TecnoSoluciones_' . date('Y-m-d') . '.pdf', 'I');
        exit();
    }
}

if (isset($_GET['generar'])) {
    $controller = new ReporteController();
    $controller->generarPDF();
}