<?php

use backend\assets\AppAsset;
use backend\assets\FontAwesomeAsset;
use common\models\PermisosHelpers;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;

/** @var \yii\web\View $this */
/** @var string $content */

AppAsset::register($this);
FontAwesomeAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <link rel="icon" href="<?= Yii::getAlias('@web') ?>/images/logo.png" type="image/png">
    <?php $this->head() ?>
    <style>
        .uno-navbar {
            background-color: #4a0919 !important;
            border-bottom: 2px solid #ffc107;
        }
        .uno-navbar .navbar-brand {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            color: #ffffff !important;
        }
        .uno-navbar .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background-color: #7a122c;
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 8px;
            padding: 0.42rem 0.78rem;
            font-weight: 600;
            white-space: nowrap;
            transition: all 0.2s ease;
        }
        .uno-navbar .nav-link:hover,
        .uno-navbar .nav-link:focus {
            background-color: #911433;
            border-color: #ffc107;
            color: #ffffff !important;
            transform: translateY(-1px);
        }
        .uno-navbar .nav-link.active,
        .uno-navbar .nav-item.show > .nav-link {
            background-color: #ffc107 !important;
            border-color: #ffc107 !important;
            color: #1f1f1f !important;
            font-weight: 700;
        }
        .uno-navbar .dropdown-menu {
            background-color: #5c0c20;
            border: 1px solid rgba(255, 193, 7, 0.45);
            border-radius: 10px;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.28);
            padding: 0.45rem;
        }
        .uno-navbar .dropdown-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #ffffff;
            border-radius: 7px;
            padding: 0.5rem 0.85rem;
            font-weight: 500;
            transition: all 0.18s ease;
        }
        .uno-navbar .dropdown-item:hover,
        .uno-navbar .dropdown-item:focus {
            background-color: #7a122c;
            color: #ffc107;
        }
        .uno-btn-salir {
            display: inline-flex !important;
            align-items: center;
            gap: 6px;
            background-color: #7a122c !important;
            border: 1px solid #ffc107 !important;
            color: #ffffff !important;
            border-radius: 999px !important;
            padding: 0.42rem 1rem !important;
            font-weight: 600;
            white-space: nowrap;
            transition: all 0.2s ease;
        }
        .uno-btn-salir:hover,
        .uno-btn-salir:focus {
            background-color: #ffc107 !important;
            border-color: #ffc107 !important;
            color: #1f1f1f !important;
            transform: translateY(-1px);
        }
    </style>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header id="header">
    <?php
    // 1. Inicialización segura de roles
    $es_admin = false;
    $es_super_admin = false;

    if (!Yii::$app->user->isGuest) {
        $es_admin = PermisosHelpers::requerirMinimoRol('Admin');
        $es_super_admin = PermisosHelpers::requerirMinimoRol('SuperUsuario');
    }

    // 2. Título de la barra según el nivel de acceso
    if (!Yii::$app->user->isGuest && $es_super_admin) {
        $brandLabel = 'UNO Estatus <i class="fa fa-plug"></i> SuperAdmin';
    } elseif (!Yii::$app->user->isGuest && $es_admin) {
        $brandLabel = 'UNO Estatus <i class="fa fa-plug"></i> Admin';
    } else {
        $brandLabel = 'UNO <i class="fa fa-plug"></i>';
    }

    NavBar::begin([
        'brandLabel' => $brandLabel,
        'brandUrl' => Yii::$app->homeUrl,
        'options' => [
            'class' => 'navbar-expand-lg navbar-dark fixed-top uno-navbar shadow-sm',
        ],
    ]);

    // 3. Menú principal (izquierda/centro)
    $menuItems = [
        ['label' => '<i class="fa fa-home"></i> Inicio', 'url' => ['site/index']],
    ];

    // Opciones operativas: visibles para Admin y SuperUsuario
    if (!Yii::$app->user->isGuest && $es_admin) {
        $menuItems[] = ['label' => '<i class="fa fa-graduation-cap"></i> Estatus de alumnos', 'url' => ['tramite/index']];
        $menuItems[] = ['label' => '<i class="fa fa-calendar-plus-o"></i> Crear citas', 'url' => ['disponibilidad-cita/index']];
        $menuItems[] = ['label' => '<i class="fa fa-calendar-check-o"></i> Citas Agendadas', 'url' => ['cita-entrega/index']];
        $menuItems[] = ['label' => '<i class="fa fa-exclamation-triangle"></i> Reportes de Fallas', 'url' => ['/reporte-falla/index']];
        $menuItems[] = ['label' => '<i class="fa fa-bar-chart"></i> Reportes', 'url' => ['/reporte/index']];
    }

    // Opciones de configuración: exclusivas para SuperUsuario agrupadas en un solo menú
    if (!Yii::$app->user->isGuest && $es_super_admin) {
        $menuItems[] = [
            'label' => '<i class="fa fa-cogs"></i> Herramientas de administración',
            'items' => [
                ['label' => '<i class="fa fa-users"></i> Usuarios', 'url' => ['user/index']],
                ['label' => '<i class="fa fa-id-card"></i> Perfiles', 'url' => ['perfil/index']],
                ['label' => '<i class="fa fa-key"></i> Roles', 'url' => ['rol/index']],
                ['label' => '<i class="fa fa-list-alt"></i> Estados', 'url' => ['estado/index']],
            ],
        ];
    }

    echo Nav::widget([
        'options' => ['class' => 'navbar-nav me-auto gap-1 align-items-lg-center'],
        'encodeLabels' => false,
        'items' => $menuItems,
    ]);

    // 4. Botón de sesión anclado a la esquina derecha
    $rightItems = [];
    if (Yii::$app->user->isGuest) {
        $rightItems[] = [
            'label' => '<i class="fa fa-sign-in"></i> Login',
            'url' => ['site/login'],
            'linkOptions' => ['class' => 'uno-btn-salir'],
        ];
    } else {
        $rightItems[] = [
            'label' => '<i class="fa fa-sign-out"></i> Salir (' . Html::encode(Yii::$app->user->identity->username) . ')',
            'url' => ['/site/logout'],
            'linkOptions' => [
                'data-method' => 'post',
                'class' => 'logout uno-btn-salir',
            ],
        ];
    }

    echo Nav::widget([
        'options' => ['class' => 'navbar-nav ms-auto align-items-lg-center mt-2 mt-lg-0'],
        'encodeLabels' => false,
        'items' => $rightItems,
    ]);

    NavBar::end();
    ?>
</header>

<main id="main" class="flex-grow-1" role="main" style="margin-top: 64px;">
    <div class="container">
        <?= $content ?>
    </div>

    <?php if (Yii::$app->controller->action->id !== 'index'): ?>
        <button type="button" class="btn btn-regresar-global d-print-none" title="Regresar" onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href = '<?= Yii::$app->homeUrl ?>'; }">
            <i class="fa fa-arrow-left" aria-hidden="true"></i> <span>Regresar</span>
        </button>
    <?php endif; ?>
</main>

<footer class="footer mt-auto py-3 text-muted">
    <div class="container">
        <p class="float-start">&copy; UNO <?= date('Y') ?></p>
        <p class="float-end"><?= Yii::powered() ?></p>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>