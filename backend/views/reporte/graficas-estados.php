<?php

declare(strict_types=1);

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var array $datos */
/** @var int $totalGeneral */

$this->title = 'Reporte Estadístico de Alumnos por Estado';
$this->params['breadcrumbs'][] = ['label' => 'Generación de Reportes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$labels = array_column($datos, 'nombre');
$totales = array_map(static fn (array $r): int => (int) $r['total'], $datos);
$porcentajes = array_map(
    static fn (int $t): float => $totalGeneral > 0 ? round(($t / $totalGeneral) * 100, 1) : 0.0,
    $totales
);
?>

<style>
.hoja-uno {
    background: #ffffff;
    border: 1px solid #e2d1d6;
    border-radius: 12px;
    padding: 2rem;
}
.encabezado-reporte {
    gap: 1rem;
}
.tarjeta-grafica {
    background: #fcf9fa;
    border: 1px solid #efe3e7;
    border-radius: 10px;
    padding: 1.25rem;
    height: 100%;
    overflow: hidden;
}
.grafica-contenedor {
    position: relative;
    width: 100%;
    height: 300px;
}
.grafica-contenedor-pastel {
    position: relative;
    width: 100%;
    height: 320px;
}
.tabla-resumen-uno thead th {
    background-color: #7d0d30 !important;
    color: #ffffff !important;
    border-color: #670a27 !important;
    padding: 0.6rem 0.75rem;
    font-weight: 600;
}
.tabla-resumen-uno tbody tr:hover {
    background-color: #fdf6f8;
}
.btn-accion-uno {
    background-color: #7d0d30;
    border-color: #7d0d30;
    transition: background-color 0.2s ease, transform 0.15s ease;
}
.btn-accion-uno:hover {
    background-color: #620925;
    border-color: #620925;
    color: #ffffff;
}
@media print {
    @page {
        margin: 0.8cm;
    }
    header, footer, nav, .breadcrumb, .no-print, .btn-regresar-global {
        display: none !important;
    }
    body, .container, main {
        margin: 0 !important;
        padding: 0 !important;
        max-width: 100% !important;
        background: #ffffff !important;
    }
    .hoja-uno {
        border: none !important;
        box-shadow: none !important;
        padding: 0.5cm !important;
    }
    .tarjeta-grafica {
        background: #ffffff !important;
        border: 1px solid #e5d8dc !important;
        height: auto !important;
        display: block !important;
        overflow: hidden !important;
        padding: 1rem 1rem 1.25rem 1rem !important;
        break-inside: avoid;
        page-break-inside: avoid;
        margin-bottom: 1rem;
    }
    .grafica-contenedor {
        height: 260px !important;
    }
    .grafica-contenedor-pastel {
        height: 300px !important;
    }
    .grafica-contenedor canvas,
    .grafica-contenedor-pastel canvas {
        max-width: 100% !important;
        max-height: 100% !important;
        width: auto !important;
        height: 100% !important;
        margin: 0 auto !important;
        display: block !important;
    }
    .table-responsive {
        overflow: visible !important;
        break-inside: avoid;
        page-break-inside: avoid;
    }
}
</style>

<div class="reporte-graficas-estados py-2">
    <!-- Barra de acciones (oculta al imprimir/PDF) -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2 no-print">
        <?= Html::a('← Regresar a Reportes', ['index'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
        <button type="button" onclick="window.print()" class="btn text-white btn-sm px-3 btn-accion-uno">
            🖨️ Imprimir / Exportar PDF
        </button>
    </div>

    <!-- Hoja con formato institucional UNO -->
    <div class="hoja-uno shadow-sm">
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between border-bottom pb-3 mb-4 encabezado-reporte">
            <div>
                <?= Html::img(Yii::getAlias('@web/images/UnoiM.png'), [
                    'alt' => 'UNO',
                    'style' => 'max-height: 55px;',
                ]) ?>
            </div>
            <div class="text-start text-md-end">
                <h2 class="h5 fw-bold mb-1 text-uppercase" style="color: #7d0d30;">
                    <?= Html::encode($this->title) ?>
                </h2>
                <small class="text-muted">Fecha de emisión: <?= date('d/m/Y H:i') ?> | Total de alumnos: <?= $totalGeneral ?></small>
            </div>
        </div>

        <div class="row g-4 align-items-stretch mb-4">
            <div class="col-12 col-lg-7">
                <div class="tarjeta-grafica">
                    <h6 class="fw-bold text-center mb-3" style="color: #4a1525;">Cantidad de alumnos por estado (Barras)</h6>
                    <div class="grafica-contenedor">
                        <canvas id="graficaBarrasEstados"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-5">
                <div class="tarjeta-grafica">
                    <h6 class="fw-bold text-center mb-3" style="color: #4a1525;">Distribución porcentual (Pastel)</h6>
                    <div class="grafica-contenedor-pastel">
                        <canvas id="graficaPastelEstados"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla resumen -->
        <div class="table-responsive mt-2">
            <table class="table table-bordered table-sm align-middle mb-0 tabla-resumen-uno">
                <thead>
                    <tr>
                        <th>Estado del trámite</th>
                        <th class="text-center">Cantidad de alumnos</th>
                        <th class="text-center">Porcentaje</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($datos as $i => $fila): ?>
                        <tr>
                            <td><?= Html::encode($fila['nombre']) ?></td>
                            <td class="text-center fw-semibold"><?= (int) $fila['total'] ?></td>
                            <td class="text-center"><?= $porcentajes[$i] ?>%</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labelsEstados = <?= json_encode($labels, JSON_UNESCAPED_UNICODE) ?>;
const totalesEstados = <?= json_encode($totales) ?>;
const porcentajesEstados = <?= json_encode($porcentajes) ?>;
const coloresUNO = ['#7d0d30', '#b51746', '#d97706', '#0d6efd', '#198754', '#6f42c1'];

const chartBarras = new Chart(document.getElementById('graficaBarrasEstados'), {
    type: 'bar',
    data: {
        labels: labelsEstados,
        datasets: [{
            label: 'Alumnos',
            data: totalesEstados,
            backgroundColor: coloresUNO,
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});

const chartPastel = new Chart(document.getElementById('graficaPastelEstados'), {
    type: 'pie',
    data: {
        labels: labelsEstados.map((l, i) => l + ' (' + porcentajesEstados[i] + '%)'),
        datasets: [{
            data: totalesEstados,
            backgroundColor: coloresUNO
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    boxWidth: 14,
                    padding: 10,
                    font: { size: 11 }
                }
            }
        }
    }
});

window.addEventListener('beforeprint', () => {
    chartBarras.resize();
    chartPastel.resize();
});
</script>