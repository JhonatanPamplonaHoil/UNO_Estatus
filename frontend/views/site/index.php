<?php

declare(strict_types=1);

/** @var yii\web\View $this */
use yii\bootstrap5\Alert;
use yii\helpers\Html;

$this->title = 'UNO Estatus - Sistema de Titulación';
$this->params['meta_description'] = 'Sistema de seguimiento de trámite de titulación para egresados de la Universidad de Oriente de Valladolid.';
$this->params['meta_keywords'] = 'uno, titulacion, tramite, egresados, valladolid, yii2';
?>
<style>
    .uno-carousel-wrapper {
        max-width: 780px;
        margin: 0 auto;
    }

    .uno-carousel-img {
        width: 100%;
        aspect-ratio: 16 / 9;
        max-height: 560px;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    .uno-carousel-caption {
        position: static;
        background: #4a121f;
        border-top: 2px solid rgba(255, 193, 7, 0.45);
        padding: 0.6rem 1rem;
        text-align: center;
    }

    @media (min-width: 768px) {
        .uno-carousel-caption {
            position: absolute;
            left: 50%;
            bottom: 1rem;
            transform: translateX(-50%);
            width: min(92%, 680px);
            border-radius: 0.65rem;
            border: 1px solid rgba(255, 193, 7, 0.35);
            background: rgba(58, 12, 26, 0.86);
            padding: 0.55rem 1.2rem;
        }
    }
</style>

<div class="site-index">

    <!-- Banner Principal con Distribución de 2 Columnas -->
    <div class="p-4 p-md-5 mb-4 rounded-3 shadow-sm text-white position-relative overflow-hidden" 
         style="background: url('<?= Yii::getAlias('@web') ?>/images/fondo_banner.png') center/cover no-repeat; border-left: 8px solid #4a121f;">
        
        <div class="container-fluid py-2 position-relative" style="z-index: 2;">
            
            <div class="row align-items-center">
                <!-- Columna Izquierda: Título, Descripción y Botones -->
                <div class="col-lg-8">
                    <h1 class="display-6 fw-bold text-white mb-2" style="text-shadow: 0 2px 4px rgba(0,0,0,0.5);">
                        Sistema de Seguimiento de Titulación <i class="fa fa-graduation-cap ms-2"></i>
                    </h1>
                    <p class="fs-5 text-light mb-4" style="text-shadow: 0 1px 3px rgba(0,0,0,0.6);">
                        Plataforma oficial para la gestión y estatus de trámites de titulación de egresados de la Universidad de Oriente de Valladolid.
                    </p>
                    
                    <!-- Acciones de Usuario -->
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <?php if (Yii::$app->user->isGuest): ?>
                            <?= Html::a('Comience Hoy', ['site/signup'], ['class' => 'btn btn-lg btn-light text-dark fw-bold shadow-sm']) ?>
                            <?= Html::a('Iniciar Sesión', ['site/login'], ['class' => 'btn btn-lg btn-outline-light shadow-sm']) ?>
                        <?php else: ?>
                            <span class="badge bg-light text-dark fs-6 p-2 shadow-sm">
                                Bienvenido, <?= Html::encode(Yii::$app->user->identity->username) ?>
                            </span>
                            <?= Html::a('Ver Mi Trámite', ['tramite/index'], ['class' => 'btn btn-lg btn-warning shadow-sm fw-bold']) ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Columna Derecha: Logo Institucional con Fondo Blanco -->
                <div class="col-lg-4 text-lg-end text-center mt-4 mt-lg-0">
                    <div class="bg-white p-3 rounded-3 shadow-sm d-inline-block">
                        <?= Html::img('@web/images/logo_uno.png', [
                            'alt' => 'Logo Universidad de Oriente', 
                            'style' => 'height: 65px; object-fit: contain;'
                        ]) ?>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Alerta Informativa -->
    <?= Alert::widget([
        'options' => [
            'class' => 'alert shadow-sm rounded-3 border-0 text-dark',
            'style' => 'background-color: #f4e8eb; border-left: 4px solid #6b1d2f !important;',
        ],
        'body' => '<i class="fa fa-info-circle me-2" style="color: #6b1d2f;"></i> Consulta de forma ágil el avance de tu expediente de titulación en tiempo real.',
    ]); ?>

    <!-- Etapas del Proceso de Titulación -->
    <div class="body-content my-4">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card h-100 border-0 shadow-sm rounded-3 p-3">
                    <div class="card-body">
                        <h3 class="h4 fw-bold" style="color: #6b1d2f;"><i class="fa fa-file-text me-2"></i>1. Requisitos</h3>
                        <p class="text-secondary mt-3">
                            Inicia tu proceso adjuntando la documentación requerida para la revisión previa por el departamento escolar.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card h-100 border-0 shadow-sm rounded-3 p-3">
                    <div class="card-body">
                        <h3 class="h4 fw-bold" style="color: #6b1d2f;"><i class="fa fa-line-chart me-2"></i>2. Seguimiento</h3>
                        <p class="text-secondary mt-3">
                            Monitorea los avances de cada etapa de tu trámite y recibe notificaciones cuando cambie el estatus de tu solicitud.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card h-100 border-0 shadow-sm rounded-3 p-3">
                    <div class="card-body">
                        <h3 class="h4 fw-bold" style="color: #6b1d2f;"><i class="fa fa-certificate me-2"></i>3. Titulación</h3>
                        <p class="text-secondary mt-3">
                            Consulta la fecha asignada para el acto protocolario y la emisión final de tu título profesional.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Carrusel de Imágenes Institucionales -->
    <div class="my-4">
        <div class="uno-carousel-wrapper">
            <div id="carouselUno" class="carousel slide rounded-3 overflow-hidden shadow-sm" style="border: 2px solid rgba(107, 29, 47, 0.25);">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselUno" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Imagen 1"></button>
                    <button type="button" data-bs-target="#carouselUno" data-bs-slide-to="1" aria-label="Imagen 2"></button>
                    <button type="button" data-bs-target="#carouselUno" data-bs-slide-to="2" aria-label="Imagen 3"></button>
                </div>

                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="<?= Yii::getAlias('@web') ?>/images/uno_somos_1.jpg" class="uno-carousel-img" alt="Somos UNO - Comunidad de egresados">
                        <div class="carousel-caption uno-carousel-caption">
                            <h5 class="fw-bold mb-1" style="color: #ffc107;">Somos UNO — Universidad de Oriente</h5>
                            <p class="mb-0 small text-white">Acompañamos a nuestros egresados en el seguimiento de su proceso de titulación.</p>
                        </div>
                    </div>

                    <div class="carousel-item">
                        <img src="<?= Yii::getAlias('@web') ?>/images/uno_seguimiento_2.jpg" class="uno-carousel-img" alt="Seguimiento en línea del trámite">
                        <div class="carousel-caption uno-carousel-caption">
                            <h5 class="fw-bold mb-1" style="color: #ffc107;">Seguimiento Claro de tu Trámite</h5>
                            <p class="mb-0 small text-white">Consulta el estatus de tu expediente y mantente al tanto de cada actualización.</p>
                        </div>
                    </div>

                    <div class="carousel-item">
                        <img src="<?= Yii::getAlias('@web') ?>/images/uno_titulacion_3.jpg" class="uno-carousel-img" alt="Entrega de documento y titulación">
                        <div class="carousel-caption uno-carousel-caption">
                            <h5 class="fw-bold mb-1" style="color: #ffc107;">Tu Título y Logro Profesional</h5>
                            <p class="mb-0 small text-white">Respaldo institucional para culminar tu etapa como egresado de la UNO.</p>
                        </div>
                    </div>
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#carouselUno" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Anterior</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselUno" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Siguiente</span>
                </button>
            </div>
        </div>
    </div>

</div>