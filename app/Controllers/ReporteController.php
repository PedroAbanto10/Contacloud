<?php
/**
 * app/Controllers/ReporteController.php
 * ---------------------------------------------------------
 * Panel de Reportes: indicadores calculados en vivo a partir
 * de las tablas ya existentes (no tiene tabla propia), más
 * exportación a CSV (se abre directo en Excel).
 *
 * PDF y .xlsx nativo (con formato/colores) requieren una
 * librería como mPDF o PhpSpreadsheet, instalable vía Composer
 * cuando el servidor tenga acceso a internet. CSV no necesita
 * ninguna librería — por eso es lo que se entrega en esta fase.
 * ---------------------------------------------------------
 */

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Models\Cliente;
use App\Models\Declaracion;
use App\Models\Tarea;
use App\Models\Factura;
use App\Config\Database;

class ReporteController
{
    private const ROLES_VER = ['Administrador', 'Supervisor', 'Asistente', 'Practicante'];

    public function index(): void
    {
        AuthMiddleware::handle(self::ROLES_VER);

        $resumen = [
            'clientes_activos'         => Cliente::countActivos(),
            'declaraciones_pendientes' => Declaracion::countPendientes(),
            'declaraciones_vencidas'   => Declaracion::countVencidas(),
            'cobranza_mes'             => Factura::sumCobranzaMes(),
            'honorarios_pendientes'    => Factura::sumHonorariosPendientes(),
        ];

        $rentabilidad = Factura::totalesPorCliente();

        require BASE_PATH . '/app/Views/reportes/index.php';
    }

    /**
     * Exporta un reporte a CSV. ?route=reportes.export&tipo=declaraciones|facturas|tareas|clientes
     */
    public function export(): void
    {
        AuthMiddleware::handle(self::ROLES_VER);

        $tipo = $_GET['tipo'] ?? '';
        $db = Database::getConnection();

        switch ($tipo) {
            case 'clientes':
                $filas = $db->query('SELECT ruc, razon_social, regimen, telefono, correo, honorarios, estado FROM clientes')->fetchAll();
                $encabezados = ['RUC', 'Razón Social', 'Régimen', 'Teléfono', 'Correo', 'Honorarios', 'Estado'];
                break;

            case 'declaraciones':
                $filas = $db->query(
                    "SELECT c.razon_social, d.tipo, d.periodo, d.fecha_vencimiento, d.estado
                     FROM declaraciones d INNER JOIN clientes c ON c.id = d.cliente_id
                     ORDER BY d.fecha_vencimiento"
                )->fetchAll();
                $encabezados = ['Cliente', 'Tipo', 'Periodo', 'Vencimiento', 'Estado'];
                break;

            case 'facturas':
                $filas = $db->query(
                    "SELECT c.razon_social, f.concepto, f.monto, f.fecha_vencimiento, f.estado, f.fecha_pago
                     FROM facturas f INNER JOIN clientes c ON c.id = f.cliente_id
                     ORDER BY f.fecha_vencimiento"
                )->fetchAll();
                $encabezados = ['Cliente', 'Concepto', 'Monto', 'Vencimiento', 'Estado', 'Fecha de pago'];
                break;

            case 'tareas':
                $filas = $db->query(
                    "SELECT t.titulo, u.name AS asignado, t.fecha_limite, t.prioridad, t.estado
                     FROM tareas t LEFT JOIN users u ON u.id = t.asignado_a
                     ORDER BY t.fecha_limite"
                )->fetchAll();
                $encabezados = ['Tarea', 'Asignado a', 'Fecha límite', 'Prioridad', 'Estado'];
                break;

            default:
                http_response_code(400);
                echo 'Tipo de reporte no válido.';
                exit;
        }

        $nombreArchivo = 'reporte_' . $tipo . '_' . date('Y-m-d') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');

        $salida = fopen('php://output', 'w');
        fputs($salida, "\xEF\xBB\xBF"); // BOM UTF-8, para que Excel muestre bien las tildes
        fputcsv($salida, $encabezados);

        foreach ($filas as $fila) {
            fputcsv($salida, $fila);
        }

        fclose($salida);
        exit;
    }
}
