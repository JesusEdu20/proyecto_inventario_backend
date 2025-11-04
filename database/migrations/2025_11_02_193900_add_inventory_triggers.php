<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    

    public function up(): void
    {
        DB::unprepared('
        CREATE TRIGGER tr_verificar_flujo_inventario
        BEFORE INSERT ON inventario_transaccion
        FOR EACH ROW
        BEGIN
            DECLARE tipo_movimiento ENUM(\'salida\', \'entrada\');

            SELECT mt.tipo INTO tipo_movimiento
            FROM motivo_transaccion mt
            WHERE mt.id = NEW.motivo_transaccion_id;

            IF NEW.cantidad = 0 THEN
                SIGNAL SQLSTATE \'45000\' SET MESSAGE_TEXT = \'Cantidad cero no permitida.\';
            ELSEIF NEW.cantidad > 0 AND tipo_movimiento <> \'entrada\' THEN
                SIGNAL SQLSTATE \'45000\' SET MESSAGE_TEXT = \' Cantidad positiva solo válida para entradas.\';
            ELSEIF NEW.cantidad < 0 AND tipo_movimiento <> \'salida\' THEN
                SIGNAL SQLSTATE \'45000\' SET MESSAGE_TEXT = \' Cantidad negativa solo válida para salidas.\';
            END IF;
        END
    ');

        DB::unprepared('
        CREATE TRIGGER tr_verificar_stock_disponible
        BEFORE INSERT ON inventario_transaccion
        FOR EACH ROW
        BEGIN
            DECLARE stock_actual DECIMAL(10,2);
            DECLARE tipo_movimiento ENUM(\'salida\', \'entrada\');

            SELECT mt.tipo INTO tipo_movimiento
            FROM motivo_transaccion mt
            WHERE mt.id = NEW.motivo_transaccion_id;

            IF tipo_movimiento = \'salida\' THEN
                SELECT stock INTO stock_actual
                FROM inventario_stock
                WHERE lote_id = NEW.lote_id AND almacen_id = NEW.almacen_id
                FOR UPDATE;

                IF stock_actual IS NULL THEN
                    SET stock_actual = 0;
                END IF;

                IF (stock_actual + NEW.cantidad) < 0 THEN
                    SIGNAL SQLSTATE \'45000\' SET MESSAGE_TEXT = \' Stock insuficiente para esta salida.\';
                END IF;
            END IF;
        END
    ');

        DB::unprepared('
        CREATE TRIGGER tr_actualizar_stock_after_insert
        AFTER INSERT ON inventario_transaccion
        FOR EACH ROW
        BEGIN
            INSERT INTO inventario_stock (almacen_id, lote_id, stock)
            VALUES (NEW.almacen_id, NEW.lote_id, NEW.cantidad)
            ON DUPLICATE KEY UPDATE stock = stock + NEW.cantidad;
        END
    ');
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS tr_verificar_flujo_inventario');
        DB::unprepared('DROP TRIGGER IF EXISTS tr_verificar_stock_disponible');
        DB::unprepared('DROP TRIGGER IF EXISTS tr_actualizar_stock_after_insert');
    }
};
