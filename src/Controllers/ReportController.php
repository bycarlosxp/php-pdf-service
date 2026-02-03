<?php

namespace App\Controllers;

use App\Services\PDFService;

class ReportController
{
    private $pdfService;

    public function __construct()
    {
        $this->pdfService = new PDFService();
    }

    public function generateMonthlyReport($input)
    {
        try {
            // Validar entrada
            if (!isset($input['mes']) || !isset($input['anio'])) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'error' => 'Se requieren los parámetros mes y anio'
                ]);
                return;
            }

            $mes = intval($input['mes']);
            $anio = intval($input['anio']);

            // Validar rangos
            if ($mes < 1 || $mes > 12) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'error' => 'El mes debe estar entre 1 y 12'
                ]);
                return;
            }

            if ($anio < 2000 || $anio > 2100) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'error' => 'El año debe estar entre 2000 y 2100'
                ]);
                return;
            }

            // Generar PDF
            $filename = $this->pdfService->generateMonthlyReport($mes, $anio);

            echo json_encode([
                'success' => true,
                'filename' => $filename,
                'download_url' => "http://localhost:8080/download/{$filename}"
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function downloadReport($filename)
    {
        try {
            $filepath = __DIR__ . '/../../generated/' . basename($filename);

            if (!file_exists($filepath)) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'error' => 'Reporte no encontrado'
                ]);
                return;
            }

            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
            header('Content-Length: ' . filesize($filepath));
            readfile($filepath);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function listReports()
    {
        try {
            $directory = __DIR__ . '/../../generated/';
            $files = [];

            if (is_dir($directory)) {
                $items = scandir($directory);
                foreach ($items as $item) {
                    if ($item != '.' && $item != '..' && pathinfo($item, PATHINFO_EXTENSION) === 'pdf') {
                        $files[] = [
                            'filename' => $item,
                            'size' => filesize($directory . $item),
                            'created' => date('Y-m-d H:i:s', filectime($directory . $item))
                        ];
                    }
                }
            }

            echo json_encode([
                'success' => true,
                'reports' => $files
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
}
