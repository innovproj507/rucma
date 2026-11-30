<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Linea base del esquema. Usa CREATE TABLE IF NOT EXISTS, asi que en una base
 * que ya existe (produccion, o rucma2 local) no cambia nada y solo queda
 * registrada; en una base vacia crea todas las tablas. Los cambios
 * posteriores van en migraciones nuevas (reemplazan a db_changes_for_production_*.sql).
 *
 * Nota: no incluye datos semilla (oficinas, roles, permisos, usuarios).
 */
class EsquemaBase extends Migration
{
    public function up()
    {
        $sql = file_get_contents(APPPATH . 'Database/Schema/base.sql');
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        foreach (array_filter(array_map('trim', preg_split('/;\s*\n/', $sql))) as $sentencia) {
            // Ignora el bloque de comentarios inicial.
            $sentencia = trim(preg_replace('/^--.*$/m', '', $sentencia));
            if ($sentencia !== '') {
                $this->db->query($sentencia);
            }
        }
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
    }

    public function down()
    {
        // Intencionalmente vacio: no se borran tablas con datos reales.
    }
}
