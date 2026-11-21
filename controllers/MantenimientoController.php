<?php

namespace app\controllers;

use app\components\Migraciones;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Mantenimiento para hostings sin consola (InfinityFree), protegido con la clave
 * MANTENIMIENTO_CLAVE del .env del sitio (la agrega deploy/publicar.php):
 *
 *   index.php?r=mantenimiento/index&clave=...   ver y aplicar las actualizaciones de la base
 *   index.php?r=mantenimiento/migrar            lo mismo, en JSON, para el script de publicar
 *
 * Usa un diseño mínimo propio: antes de migrar puede que falten tablas del sitio.
 * Sin la clave correcta responde "no encontrado", como si la página no existiera.
 */
class MantenimientoController extends Controller
{
    public $layout = 'mantenimiento';

    public function behaviors()
    {
        return [
            'verbs' => ['class' => VerbFilter::class, 'actions' => ['migrar' => ['POST']]],
        ];
    }

    public function beforeAction($action)
    {
        // El script de publicar llama a "migrar" sin sesión: lo protege la clave, no el CSRF.
        if ($action->id === 'migrar') {
            $this->enableCsrfValidation = false;
        }

        if (!parent::beforeAction($action)) {
            return false;
        }

        $clave = (string) (Yii::$app->request->post('clave') ?? Yii::$app->request->get('clave', ''));
        $env = @parse_ini_file(Yii::getAlias('@app/.env')) ?: [];
        $correcta = (string) ($env['MANTENIMIENTO_CLAVE'] ?? '');

        if ($correcta === '' || !hash_equals($correcta, $clave)) {
            throw new NotFoundHttpException('Página no encontrada.');
        }

        return true;
    }

    public function actionIndex(string $clave)
    {
        $resultado = Yii::$app->request->isPost ? Migraciones::aplicar() : null;

        return $this->render('index', [
            'clave' => $clave,
            'resultado' => $resultado,
            'pendientes' => Migraciones::pendientes(),
        ]);
    }

    public function actionMigrar()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $resultado = Migraciones::aplicar();

        return $resultado + ['ok' => $resultado['error'] === null];
    }
}
