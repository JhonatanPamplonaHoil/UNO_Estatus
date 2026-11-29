<?php

declare(strict_types=1);

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var array $etapas */

$this->title = 'Generación de Reportes';
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
.uno-reporte-header {
    border-bottom: 2px solid #efe3e7;
    padding-bottom: 0.85rem;
}
.uno-seccion-card {
    border: 1px solid #ead8de !important;
    border-radius: 0.9rem !important;
    overflow: hidden;
}
.uno-seccion-header {
    background: linear-gradient(90deg, #fdf7f9 0%, #ffffff 100%);
    border-bottom: 1px solid #efe3e7;
    color: #4a1525;
    font-weight: 700;
    padding: 0.85rem 1.25rem;
}
.uno-report-btn {
    display: flex;
    align-items: center;
    justify-content: space-between;
    border: 1.5px solid #e2d1d6;
    border-left: 5px solid #7d0d30;
    background-color: #ffffff;
    color: #2b030f;
    font-weight: 600;
    text-align: left;
    padding: 0.95rem 1.25rem;
    border-radius: 0.75rem;
    transition: all 0.2s ease;
}
.uno-report-btn::after {
    content: "→";
    font-weight: 700;
    opacity: 0.55;
    transition: transform 0.2s ease, opacity 0.2s ease;
}
.uno-report-btn:hover,
.uno-report-btn:focus {
    background-color: #7d0d30;
    border-color: #7d0d30;
    color: #ffffff;
    transform: translateX(4px);
    box-shadow: 0 4px 10px rgba(125, 13, 48, 0.15);
}
.uno-report-btn:hover::after,
.uno-report-btn:focus::after {
    opacity: 1;
    transform: translateX(3px);
}
</style>

<div class="reporte-index py-2">
    <div class="mb-4 uno-reporte-header">
        <h1 class="h3 fw-bold mb-1" style="color: #7d0d30;"><?= Html::encode($this->title) ?></h1>
        <p class="text-muted small mb-0">Selecciona el tipo de reporte o listado que deseas consultar y exportar.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">

            <!-- Sección 1: Gráficas generales -->
            <div class="card uno-seccion-card shadow-sm mb-4">
                <div class="uno-seccion-header">📊 Reportes Estadísticos y Gráficas</div>
                <div class="card-body p-3 p-md-4 d-grid gap-2">
                    <?= Html::a(
                        '📊 Gráficas de Alumnos por Estado de Trámite (Barras y Pastel)',
                        ['graficas-estados'],
                        ['class' => 'btn uno-report-btn']
                    ) ?>

                    <?= Html::a(
                        '🛠️ Gráfica de Barras de Fallas Presentadas en el Sistema',
                        ['graficas-fallas'],
                        ['class' => 'btn uno-report-btn']
                    ) ?>
                </div>
            </div>

            <!-- Sección 2: Listas de alumnos por cada estado -->
            <div class="card uno-seccion-card shadow-sm">
                <div class="uno-seccion-header">📋 Listados de Alumnos por Estado</div>
                <div class="card-body p-3 p-md-4 d-grid gap-2">
                    <?php foreach ($etapas as $etapa): ?>
                        <?= Html::a(
                            '👤 Alumnos en estado: ' . Html::encode($etapa['nombre']),
                            ['lista-alumnos', 'etapa_id' => $etapa['id']],
                            ['class' => 'btn uno-report-btn']
                        ) ?>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </div>
</div>