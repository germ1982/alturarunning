<?php

/** @var yii\web\View $this */
/** @var bool $alumnosPublicos */

use yii\helpers\Html;

$this->title = 'Visibilidad de alumnos';
?>
<div class="contenido-visibilidad row justify-content-center mt-5 mb-5">
    <div class="col-12 col-md-10 col-lg-7">
        <?= $this->render('_encabezado') ?>

        <?= Html::beginForm(['visibilidad'], 'post') ?>
            <section class="evento-panel p-3 mb-4">
                <?= Html::hiddenInput('alumnos_publicos', '0') ?>
                <div class="form-check form-switch">
                    <?= Html::checkbox('alumnos_publicos', $alumnosPublicos, [
                        'value' => '1',
                        'class' => 'form-check-input',
                        'id' => 'alumnos-publicos',
                        'role' => 'switch',
                    ]) ?>
                    <label class="form-check-label fw-bold" for="alumnos-publicos">Mostrar los alumnos al público</label>
                </div>
                <p class="evento-tenue small mt-2 mb-0">
                    Apagado: el listado y las fichas de alumnos solo se ven con sesión iniciada, y "Alumnos" no aparece en el menú para los visitantes.
                    Encendido: cualquiera ve los alumnos activos con su foto, nombre, modalidad y carreras. Los datos privados (contacto, cuotas, objetivos, documentación) nunca son públicos.
                </p>
            </section>

            <div class="d-flex justify-content-center gap-3">
                <?= Html::submitButton('<i class="bi bi-check-lg"></i> Guardar', ['class' => 'btn btn-outline-light']) ?>
                <?= Html::a('Volver', ['index'], ['class' => 'btn btn-outline-light']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>
</div>
