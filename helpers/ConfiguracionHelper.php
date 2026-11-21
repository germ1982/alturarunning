<?php

namespace app\helpers;

use app\models\ConstantesGlobales;
use Yii;
use yii\db\Query;

/**
 * Ajustes del sitio que se cambian desde Administrar > Configuración.
 * Se guardan en dato_sistema; si un ajuste nunca se tocó, vale su valor predeterminado.
 */
class ConfiguracionHelper
{
    /** Por defecto los alumnos solo se ven con sesión iniciada. */
    public static function alumnosPublicos(): bool
    {
        return self::leer(ConstantesGlobales::TIPO_ALUMNOS_PUBLICOS) === '1';
    }

    public static function guardarAlumnosPublicos(bool $publicos): void
    {
        self::escribir(ConstantesGlobales::TIPO_ALUMNOS_PUBLICOS, 'ALUMNOS_PUBLICOS', $publicos ? '1' : '0');
    }

    private static function leer(int $tipo): ?string
    {
        try {
            $valor = Yii::$app->cache->getOrSet('configuracion_' . $tipo, static function () use ($tipo) {
                $dato = (new Query())->select('dato')->from('dato_sistema')->where(['idtipo' => $tipo])->scalar();

                return $dato === false ? '' : (string) $dato;
            }, 3600);
        } catch (\Throwable $e) {
            return null;
        }

        return $valor === '' ? null : $valor;
    }

    /**
     * Guarda el ajuste. Si el tipo todavía no existe en la base, lo crea: así no hace falta
     * correr una migración en servidores sin consola (por ejemplo, InfinityFree).
     */
    private static function escribir(int $tipo, string $nombreTipo, string $valor): void
    {
        $db = Yii::$app->db;
        $db->createCommand('INSERT IGNORE INTO {{%dato_sistema_tipo}} (idtipo, tipo) VALUES (:id, :tipo)', [':id' => $tipo, ':tipo' => $nombreTipo])->execute();

        if ((new Query())->from('dato_sistema')->where(['idtipo' => $tipo])->exists($db)) {
            $db->createCommand()->update('dato_sistema', ['dato' => $valor], ['idtipo' => $tipo])->execute();
        } else {
            $db->createCommand()->insert('dato_sistema', ['idtipo' => $tipo, 'dato' => $valor])->execute();
        }

        Yii::$app->cache->delete('configuracion_' . $tipo);
    }
}
