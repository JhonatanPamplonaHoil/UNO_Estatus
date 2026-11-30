<?php

declare(strict_types=1);

/** @var yii\web\View $this */
use yii\bootstrap5\Alert;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'UNO Estatus - Sistema de Titulación';
$this->params['meta_description'] = 'Sistema de seguimiento de trámite de titulación para egresados de la Universidad de Oriente de Valladolid.';
$this->params['meta_keywords'] = 'uno, titulacion, tramite, egresados, valladolid, yii2';
?>
<style>
    .uno-photo-hero {
        position: relative;
        overflow: hidden;
        border-radius: 26px 96px 26px 64px;
        box-shadow: 0 12px 28px rgba(74, 18, 31, 0.22);
        background-color: #580b22;
        color: #ffffff;
        min-height: 280px;
    }

    .uno-photo-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: inherit;
        padding: 6px;
        background: linear-gradient(
            155deg,
            #ffe394 0%,
            #e5b84b 20%,
            #b87d14 42%,
            rgba(229, 184, 75, 0.25) 68%,
            #f8d67c 88%,
            #9c640d 100%
        );
        -webkit-mask:
            linear-gradient(#fff 0 0) content-box,
            linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        pointer-events: none;
        z-index: 4;
    }

    .uno-hero-bg-foto {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: right 22%;
        z-index: 1;
    }

    .uno-hero-overlay-degradado {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            90deg,
            rgba(72, 10, 28, 0.97) 0%,
            rgba(115, 20, 48, 0.92) 45%,
            rgba(142, 29, 60, 0.42) 72%,
            rgba(142, 29, 60, 0.08) 100%
        );
        z-index: 2;
    }

    .uno-hero-contenido {
        position: relative;
        z-index: 3;
    }

    .uno-hero-motto {
        font-family: Georgia, "Times New Roman", serif;
        font-style: italic;
        font-size: 1.25rem;
        color: #f8d67c;
        text-shadow: 0 2px 6px rgba(0, 0, 0, 0.45);
        margin-bottom: 1rem;
    }

    .uno-stage-card {
        background: #ffffff;
        border: 1px solid rgba(107, 29, 47, 0.16);
        border-bottom: 4px solid #e5b84b;
        border-radius: 18px;
        box-shadow: 0 8px 20px rgba(74, 18, 31, 0.09);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .uno-stage-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 26px rgba(74, 18, 31, 0.15);
    }

    .uno-stage-circle {
        width: 58px;
        height: 58px;
        min-width: 58px;
        border-radius: 50%;
        background: linear-gradient(145deg, #8e1d3c 0%, #590d22 100%);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        box-shadow: 0 4px 10px rgba(89, 13, 34, 0.24);
    }

    .uno-stage-arrow {
        width: 32px;
        height: 32px;
        min-width: 32px;
        border-radius: 50%;
        background: #7d1734;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
    }

    .uno-carousel-wrapper {
        max-width: 960px;
        margin: 0 auto;
    }

    .uno-carousel-img {
        width: 100%;
        aspect-ratio: 16 / 9;
        max-height: 440px;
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

    .uno-somos-banner-degradado {
        position: relative;
        max-width: 960px;
        min-height: 225px;
        margin: 0 auto;
        border-radius: 20px;
        overflow: hidden;
        border: 2px solid rgba(229, 184, 75, 0.78);
        box-shadow: 0 12px 26px rgba(74, 18, 31, 0.16);
        background-color: #580b22;
        color: #ffffff;
    }

    .uno-somos-bg-foto {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: right center;
        z-index: 1;
    }

    .uno-somos-overlay-degradado {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            90deg,
            rgba(72, 10, 28, 0.97) 0%,
            rgba(115, 20, 48, 0.92) 44%,
            rgba(142, 29, 60, 0.45) 70%,
            rgba(142, 29, 60, 0.08) 100%
        );
        z-index: 2;
    }

    .uno-somos-contenido {
        position: relative;
        z-index: 3;
        max-width: 490px;
        padding: 1.75rem 2rem;
    }

    .uno-somos-linea-dorada {
        width: 240px;
        height: 3px;
        border-radius: 999px;
        background: linear-gradient(90deg, #f8d67c 0%, rgba(248, 214, 124, 0) 100%);
        margin: 0.25rem 0 0.75rem;
    }

    @media (max-width: 767.98px) {
        .uno-photo-hero {
            border-radius: 20px 44px 20px 28px;
        }

        .uno-hero-overlay-degradado,
        .uno-somos-overlay-degradado {
            background: linear-gradient(
                180deg,
                rgba(72, 10, 28, 0.94) 0%,
                rgba(115, 20, 48, 0.82) 100%
            );
        }

        .uno-somos-contenido {
            max-width: 100%;
            padding: 1.35rem;
        }
    }
</style>

<div class="site-index">

    <!-- Banner Principal con estudianteuno.png de fondo, degradado y borde dorado curvo -->
    <div class="p-4 p-md-5 mb-4 uno-photo-hero d-flex align-items-center">
        <img src="<?= Yii::getAlias('@web') ?>/images/estudianteuno.png"
             alt="Estudiantes Universidad de Oriente"
             class="uno-hero-bg-foto">
        <div class="uno-hero-overlay-degradado"></div>

        <div class="uno-hero-contenido w-100">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <h1 class="display-6 fw-bold text-white mb-2" style="text-shadow: 0 2px 6px rgba(0,0,0,0.45);">
                        Sistema de Seguimiento<br>
                        <span style="color: #f8d67c;">de Titulación</span>
                    </h1>
                    <p class="fs-6 text-light mb-2" style="max-width: 540px; text-shadow: 0 1px 4px rgba(0,0,0,0.5);">
                        Plataforma oficial para la gestión y estatus de trámites de titulación de egresados de la Universidad de Oriente de Valladolid.
                    </p>
                    <div class="uno-hero-motto">Tu logro, nuestro compromiso</div>

                    <!-- Acciones de Usuario (conservando tu lógica original) -->
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <?php if (Yii::$app->user->isGuest): ?>
                            <?= Html::a('<i class="fa fa-graduation-cap me-1"></i> Ver Mi Trámite <i class="fa fa-arrow-right ms-1"></i>', ['site/login'], [
                                'class' => 'btn btn-lg rounded-pill px-4 fw-bold text-white shadow-sm',
                                'style' => 'background: rgba(52, 8, 21, 0.72); border: 1.5px solid #f4c862;',
                            ]) ?>
                            <?= Html::a('Comience Hoy', ['site/signup'], ['class' => 'btn btn-lg btn-light text-dark fw-bold rounded-pill px-4 shadow-sm']) ?>
                        <?php else: ?>
                            <span class="badge bg-light text-dark fs-6 p-2 px-3 rounded-pill shadow-sm">
                                Bienvenido, <?= Html::encode(Yii::$app->user->identity->username) ?>
                            </span>
                            <?= Html::a('<i class="fa fa-graduation-cap me-1"></i> Ver Mi Trámite <i class="fa fa-arrow-right ms-1"></i>', ['tramite/index'], [
                                'class' => 'btn btn-lg btn-warning rounded-pill px-4 shadow-sm fw-bold text-dark',
                            ]) ?>
                        <?php endif; ?>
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

    <!-- Etapas del Proceso de Titulación (estilo tarjeta horizontal) -->
    <div class="body-content my-4">
        <div class="row g-3">
            <div class="col-lg-4">
                <a href="<?= Html::encode(Url::to(['/site/index'])) ?>" class="text-decoration-none d-block h-100">
                    <div class="h-100 p-3 uno-stage-card d-flex align-items-center gap-3">
                        <span class="uno-stage-circle"><i class="fa fa-file-text"></i></span>
                        <div class="flex-grow-1">
                            <h3 class="h5 fw-bold mb-1" style="color: #6b1d2f;">1. Requisitos</h3>
                            <p class="text-secondary small mb-0">
                                Inicia tu proceso adjuntando la documentación requerida para la revisión previa por el departamento escolar.
                            </p>
                        </div>
                        <span class="uno-stage-arrow"><i class="fa fa-arrow-right"></i></span>
                    </div>
                </a>
            </div>

            <div class="col-lg-4">
                <a href="<?= Html::encode(Url::to(['/tramite/index'])) ?>" class="text-decoration-none d-block h-100">
                    <div class="h-100 p-3 uno-stage-card d-flex align-items-center gap-3">
                        <span class="uno-stage-circle"><i class="fa fa-search"></i></span>
                        <div class="flex-grow-1">
                            <h3 class="h5 fw-bold mb-1" style="color: #6b1d2f;">2. Seguimiento</h3>
                            <p class="text-secondary small mb-0">
                                Monitorea los avances de cada etapa de tu trámite y recibe notificaciones cuando cambie el estatus de tu solicitud.
                            </p>
                        </div>
                        <span class="uno-stage-arrow"><i class="fa fa-arrow-right"></i></span>
                    </div>
                </a>
            </div>

            <div class="col-lg-4">
                <a href="<?= Html::encode(Url::to(['/cita-entrega/agendar'])) ?>" class="text-decoration-none d-block h-100">
                    <div class="h-100 p-3 uno-stage-card d-flex align-items-center gap-3">
                        <span class="uno-stage-circle"><i class="fa fa-graduation-cap"></i></span>
                        <div class="flex-grow-1">
                            <h3 class="h5 fw-bold mb-1" style="color: #6b1d2f;">3. Titulación</h3>
                            <p class="text-secondary small mb-0">
                                Consulta la fecha asignada para el acto protocolario y la emisión final de tu título profesional.
                            </p>
                        </div>
                        <span class="uno-stage-arrow"><i class="fa fa-arrow-right"></i></span>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Carrusel de Imágenes Institucionales (Arriba de Somos UNO) -->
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

    <!-- Sección Somos UNO (Debajo del Carrusel con Unoescuela.png y degradado) -->
    <div class="my-4">
        <div class="uno-somos-banner-degradado d-flex align-items-center">
            <img src="<?= Yii::getAlias('@web') ?>/images/Unoescuela.png"
                 alt="Universidad de Oriente - Somos UNO"
                 class="uno-somos-bg-foto">
            <div class="uno-somos-overlay-degradado"></div>

            <div class="uno-somos-contenido">
                <h2 class="h2 fw-bold mb-0">Somos <span style="color: #f8d67c;">UNO</span></h2>
                <div class="uno-somos-linea-dorada"></div>
                <p class="mb-0 text-light">
                    Acompañamos a nuestros egresados en el seguimiento de su proceso de titulación.
                </p>
            </div>
        </div>
    </div>

</div>