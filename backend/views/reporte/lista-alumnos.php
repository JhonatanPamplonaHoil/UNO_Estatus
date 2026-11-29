<?php

declare(strict_types=1);

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var array $etapa */
/** @var array $alumnos */

$this->title = 'Alumnos en estado: ' . $etapa['nombre'];
$this->params['breadcrumbs'][] = ['label' => 'Generación de Reportes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
.hoja-uno {
    background: #ffffff;
    border: 1px solid #e2d1d6;
    border-radius: 12px;
    padding: 2rem;
}
.encabezado-lista-uno {
    gap: 1rem;
}
.vacio-uno {
    background-color: #fdf7f9;
    border: 1px dashed #d8bcc4;
    border-radius: 10px;
    padding: 2.25rem 1.5rem;
    color: #5a2333;
    font-weight: 500;
}
.tabla-lista-uno thead th {
    background-color: #7d0d30 !important;
    color: #ffffff !important;
    border-color: #670a27 !important;
    padding: 0.65rem 0.75rem;
    font-weight: 600;
    white-space: nowrap;
}
.tabla-lista-uno tbody tr:hover {
    background-color: #fdf6f8;
}
.btn-pdf-lista-uno {
    background-color: #7d0d30;
    border-color: #7d0d30;
    transition: background-color 0.2s ease, transform 0.15s ease;
}
.btn-pdf-lista-uno:hover {
    background-color: #620925;
    border-color: #620925;
    color: #ffffff;
}
@media print {
    @page {
        margin: 0;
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
        padding: 1.5cm !important;
    }
    .vacio-uno {
        background-color: #ffffff !important;
        border: 1px solid #e2d1d6 !important;
    }
}
</style>

<div class="reporte-lista-alumnos py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2 no-print">
        <?= Html::a('← Regresar a Reportes', ['index'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
        <div class="d-flex flex-wrap gap-2">
            <?= Html::a('📥 Exportar a Excel', ['exportar-excel', 'etapa_id' => $etapa['id']], [
                'class' => 'btn btn-success btn-sm px-3',
            ]) ?>
            <button type="button" onclick="window.print()" class="btn text-white btn-sm px-3 btn-pdf-lista-uno">
                🖨️ Imprimir / Guardar PDF
            </button>
        </div>
    </div>

    <div class="hoja-uno shadow-sm">
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between border-bottom pb-3 mb-4 encabezado-lista-uno">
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
                <small class="text-muted">Fecha de emisión: <?= date('d/m/Y H:i') ?> | Total: <?= count($alumnos) ?> alumno(s)</small>
            </div>
        </div>

        <?php if (empty($alumnos)): ?>
            <div class="vacio-uno text-center mb-0">
                No hay alumnos registrados actualmente en este estado.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-sm align-middle mb-0 tabla-lista-uno">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nombre y Apellidos</th>
                            <th>Matrícula</th>
                            <th>Teléfono</th>
                            <th>Correo electrónico</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($alumnos as $index => $a): ?>
                            <?php
                            $nombreCompleto = trim(
                                ($a['perfil_nombre'] ?: $a['username']) . ' ' .
                                ($a['apellido_paterno'] ?? '') . ' ' .
                                ($a['apellido_materno'] ?? '')
                            );
                            ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td class="fw-semibold"><?= Html::encode($nombreCompleto) ?></td>
                                <td><?= Html::encode($a['matricula']) ?></td>
                                <td><?= Html::encode($a['telefono'] ?: 'No registrado') ?></td>
                                <td><?= Html::encode($a['email']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>