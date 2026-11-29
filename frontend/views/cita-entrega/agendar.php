<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var common\models\TramiteTitulacion $tramite */
/** @var common\models\CitaEntrega|null $citaExistente */

$this->title = 'Agendar cita de entrega de título';

$this->registerJsFile('https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js', ['position' => \yii\web\View::POS_HEAD]);
$this->registerJsFile('https://cdn.jsdelivr.net/npm/sweetalert2@11', ['position' => \yii\web\View::POS_HEAD]);

$this->registerCss("
    .cita-entrega-agendar .uno-cita-shell {
        background-color: rgba(255, 255, 255, 0.97);
        border: 1px solid rgba(125, 13, 48, 0.18);
        border-radius: 16px;
        box-shadow: 0 14px 32px rgba(74, 4, 26, 0.11);
        overflow: hidden;
    }

    .cita-entrega-agendar .uno-cita-banner {
        background: linear-gradient(135deg, #4a041a 0%, #7d0d30 100%);
        padding: 1.45rem 1.85rem;
        border-bottom: 3px solid #e9be58;
    }

    .cita-entrega-agendar .uno-cita-title {
        margin: 0;
        font-size: clamp(1.35rem, 2.3vw, 1.85rem);
        font-weight: 700;
        color: #ffffff;
        letter-spacing: -0.01em;
        line-height: 1.25;
        word-break: break-word;
    }

    .cita-entrega-agendar .uno-cita-subtitle {
        margin: 0.35rem 0 0;
        font-size: 0.92rem;
        color: rgba(255, 255, 255, 0.85);
        line-height: 1.35;
    }

    .cita-entrega-agendar .uno-cita-body {
        padding: 1.45rem 1.6rem 1.65rem;
    }

    .cita-entrega-agendar .uno-cita-programada {
        background-color: #ffffff;
        border: 1px solid rgba(25, 135, 84, 0.28);
        border-left: 5px solid #198754;
        border-radius: 12px;
        color: #1f2d26;
        padding: 1.3rem 1.45rem;
    }

    .cita-entrega-agendar .uno-cita-programada h4 {
        color: #146c43;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .cita-entrega-agendar .uno-cita-info {
        background-color: #fdf7f9;
        border: 1px solid rgba(125, 13, 48, 0.16);
        border-left: 4px solid #e9be58;
        border-radius: 10px;
        color: #2d141c;
        padding: 1rem 1.2rem;
        margin-bottom: 1.25rem;
    }

    .cita-entrega-agendar .uno-calendar-card {
        background-color: #ffffff;
        border: 1px solid rgba(125, 13, 48, 0.15);
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(125, 13, 48, 0.06);
    }

    #calendar {
        max-width: 900px;
        width: 100%;
        margin: 0 auto;
        background: #ffffff;
        padding: 20px;
        border-radius: 10px;
    }

    .fc .fc-button-primary {
        background-color: #7d0d30;
        border-color: #7d0d30;
        color: #ffffff;
        font-weight: 600;
        border-radius: 0.45rem;
        transition: background-color 0.18s ease, border-color 0.18s ease;
    }

    .fc .fc-button-primary:hover,
    .fc .fc-button-primary:not(:disabled).fc-button-active {
        background-color: #5c0620;
        border-color: #5c0620;
        color: #ffffff;
    }

    .fc .fc-col-header-cell {
        background-color: #faf5f7;
    }

    .fc .fc-col-header-cell-cushion {
        color: #4a041a;
        font-weight: 700;
        text-decoration: none;
        padding: 0.45rem 0.25rem;
        display: inline-block;
    }

    .fc .fc-daygrid-day-number {
        color: #4a041a;
        font-weight: 600;
        text-decoration: none;
        padding: 0.35rem 0.5rem;
    }

    .fc .fc-daygrid-day.fc-day-today {
        background-color: rgba(233, 190, 88, 0.14) !important;
    }

    .fc-event {
        cursor: pointer;
        border-radius: 0.4rem !important;
        padding: 0.15rem 0.4rem;
        font-size: 0.8rem;
        font-weight: 600;
        border: none !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        transition: transform 0.15s ease, filter 0.15s ease;
    }

    .fc-event:hover {
        transform: translateY(-1px);
        filter: brightness(0.96);
    }

    .fc .fc-toolbar {
        flex-wrap: wrap;
        gap: 0.6rem;
    }

    .fc .fc-toolbar-title {
        font-size: clamp(1.05rem, 2vw, 1.45rem);
        font-weight: 700;
        color: #4a041a;
        text-transform: capitalize;
    }

    @media (max-width: 767.98px) {
        .cita-entrega-agendar .uno-cita-banner {
            padding: 1.15rem 1.2rem;
        }

        .cita-entrega-agendar .uno-cita-body {
            padding: 1rem;
        }

        #calendar {
            padding: 10px;
        }

        .fc .fc-toolbar {
            justify-content: center;
        }
    }
");
?>

<div class="cita-entrega-agendar">
    <div class="uno-cita-shell">
        <div class="uno-cita-banner">
            <h2 class="uno-cita-title"><?= Html::encode($this->title) ?></h2>
            <p class="uno-cita-subtitle">Selecciona una fecha disponible o revisa el detalle de tu cita asignada</p>
        </div>

        <div class="uno-cita-body">
            <?php if ($citaExistente): ?>
                <div class="alert alert-success shadow-sm uno-cita-programada">
                    <h4><i class="fas fa-check-circle"></i> ¡Ya tienes una cita programada!</h4>
                    <hr>
                    <p style="font-size: 16px;">
                        Tu cita para recoger el título está programada para el día 
                        <strong><?= Yii::$app->formatter->asDate($citaExistente->fecha, 'php:d/m/Y') ?></strong> 
                        a las <strong><?= date('H:i', strtotime($citaExistente->hora)) ?> hrs</strong>.
                    </p>
                    <p class="mb-0">Por favor, preséntate en la ventanilla de Servicios Escolares con tu identificación oficial.</p>
                </div>
                  <div class="mt-3 pt-3 border-top">
                     <?= \yii\helpers\Html::a(
                         'Cancelar cita',
                         ['cita-entrega/cancelar-cita', 'id' => $citaExistente->id],
                         [
                          'class' => 'btn btn-outline-danger btn-sm',
                         'data' => [
                         'confirm' => '¿Estás seguro de que deseas cancelar tu cita programada? Podrás agendar otra fecha disponible.',
                         'method' => 'post',
                         ],
                         ]
                     ) ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info uno-cita-info">
                    <strong>Instrucciones:</strong> Selecciona un día en color <span class="badge" style="background-color: #28a745;">Verde</span> para agendar tu cita. Los días en rojo indican que el cupo está lleno o no hay servicio.
                </div>

                <div class="card shadow-sm uno-calendar-card">
                    <div class="card-body">
                        <div id="calendar"></div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if (!$citaExistente): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        eventDisplay: 'block',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth'
        },
        buttonText: {
            today: 'Hoy',
            month: 'Mes'
        },
        events: '<?= Url::to(['cita-entrega/eventos']) ?>',
        
        eventClick: function(info) {
            info.jsEvent.preventDefault();

            let esDisponible = info.event.extendedProps.disponible;
            let fechaFmt = info.event.extendedProps.fecha_formateada;
            let horario = info.event.extendedProps.horario;
            let disponibilidadId = info.event.id;

            if (!esDisponible) {
                Swal.fire('Cupo Lleno', 'Lo sentimos, este día ya no tiene lugares disponibles. Por favor, elige otro día en color verde.', 'error');
                return;
            }

            Swal.fire({
                title: 'Confirmar Cita',
                text: `¿Deseas agendar tu entrega para el día ${fechaFmt} en horario de ${horario}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, confirmar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('<?= Url::to(['cita-entrega/guardar-cita']) ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-CSRF-Token': yii.getCsrfToken()
                        },
                        body: new URLSearchParams({
                            'disponibilidad_id': disponibilidadId,
                            'tramite_id': <?= $tramite->id ?>
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('¡Agendada!', data.message, 'success').then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error', data.message, 'error');
                            calendar.refetchEvents();
                        }
                    })
                    .catch(error => {
                        Swal.fire('Error', 'Hubo un error de red al procesar la cita.', 'error');
                    });
                }
            });
        }
    });
    
    calendar.render();
});
</script>
<?php endif; ?>