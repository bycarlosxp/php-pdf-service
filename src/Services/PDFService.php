<?php

namespace App\Services;

use App\Config\Database;
use Dompdf\Dompdf;
use Dompdf\Options;

class PDFService
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function generateMonthlyReport($mes, $anio)
    {
        // Obtener datos del mes
        $data = $this->getMonthlyData($mes, $anio);

        // Generar HTML del reporte
        $html = $this->generateHTML($data, $mes, $anio);

        // Configurar Dompdf
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', true);
        $options->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Guardar PDF
        $filename = sprintf('reporte_%04d_%02d.pdf', $anio, $mes);
        $filepath = __DIR__ . '/../../generated/' . $filename;

        // Crear directorio si no existe
        $dir = dirname($filepath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents($filepath, $dompdf->output());

        return $filename;
    }

    private function getMonthlyData($mes, $anio)
    {
        $data = [];

        // Obtener órdenes del mes
        $stmt = $this->db->prepare("
            SELECT ot.*, c.nombre as cliente_nombre
            FROM ordenes_trabajo ot
            LEFT JOIN clientes c ON ot.id_cliente = c.id_cliente
            WHERE MONTH(ot.fecha_recepcion) = :mes 
            AND YEAR(ot.fecha_recepcion) = :anio
            ORDER BY ot.fecha_recepcion DESC
        ");
        $stmt->execute(['mes' => $mes, 'anio' => $anio]);
        $data['ordenes'] = $stmt->fetchAll();

        // Obtener máquinas activas
        $stmt = $this->db->prepare("SELECT * FROM maquinas ORDER BY estado, nombre");
        $stmt->execute();
        $data['maquinas'] = $stmt->fetchAll();

        // Calcular estadísticas
        $data['total_piezas'] = array_sum(array_column($data['ordenes'], 'cantidad'));
        $data['ordenes_completadas'] = count(array_filter($data['ordenes'], function ($o) {
            return $o['estado'] === 'Completada';
        }));
        $data['ordenes_pendientes'] = count(array_filter($data['ordenes'], function ($o) {
            return $o['estado'] === 'Pendiente';
        }));
        $data['ordenes_en_progreso'] = count(array_filter($data['ordenes'], function ($o) {
            return $o['estado'] === 'En Progreso';
        }));

        // Máquinas por estado
        $data['maquinas_activas'] = count(array_filter($data['maquinas'], function ($m) {
            return $m['estado'] === 'Activo';
        }));
        $data['maquinas_inactivas'] = count(array_filter($data['maquinas'], function ($m) {
            return $m['estado'] === 'Inactivo';
        }));
        $data['maquinas_mantenimiento'] = count(array_filter($data['maquinas'], function ($m) {
            return $m['estado'] === 'En Mantenimiento';
        }));

        return $data;
    }

    private function generateHTML($data, $mes, $anio)
    {
        $meses = [
            1 => 'Enero',
            2 => 'Febrero',
            3 => 'Marzo',
            4 => 'Abril',
            5 => 'Mayo',
            6 => 'Junio',
            7 => 'Julio',
            8 => 'Agosto',
            9 => 'Septiembre',
            10 => 'Octubre',
            11 => 'Noviembre',
            12 => 'Diciembre'
        ];

        ob_start();
        include __DIR__ . '/../Templates/monthly_report.php';
        return ob_get_clean();
    }
}
