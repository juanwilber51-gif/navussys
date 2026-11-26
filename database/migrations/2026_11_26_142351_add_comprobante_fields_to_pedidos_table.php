<?php
// Migracion para agregar campos de facturacion y boleta electronica SUNAT en pedidos
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Ejecuta las modificaciones en la tabla pedidos
    public function up(): void
    {
        // Modifica la tabla pedidos
        Schema::table('pedidos', function (Blueprint $table) {
            $table->string('tipo_comprobante', 20)->default('boleta')->after('tipo_licencia'); // boleta, factura o cotizacion
            $table->string('documento_numero', 20)->nullable()->after('tipo_comprobante'); // DNI o RUC del cliente
            $table->string('razon_social', 150)->nullable()->after('documento_numero'); // Razon social o nombre fiscal
            $table->string('direccion_fiscal', 255)->nullable()->after('razon_social'); // Direccion fiscal para facturacion
            $table->string('serie_correlativo', 30)->nullable()->after('direccion_fiscal'); // B001-000001 o F001-000001
        });
    }

    // Revierte las modificaciones
    public function down(): void
    {
        // Elimina las columnas si se revierte la migracion
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropColumn(['tipo_comprobante', 'documento_numero', 'razon_social', 'direccion_fiscal', 'serie_correlativo']);
        });
    }
};
