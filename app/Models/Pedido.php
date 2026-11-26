<?php
// Modelo Eloquent para Pedidos y Cotizaciones en Laravel 12
namespace App\Models;

// Importa la clase base del modelo Eloquent
use Illuminate\Database\Eloquent\Model;
// Importa la definicion de relacion BelongsTo
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Representa una orden de pedido o venta de un sistema web
class Pedido extends Model
{
    // Nombre de la tabla en base de datos
    protected $table = 'pedidos';

    // Campos asignables en masa
    protected $fillable = [
        'sistema_id', // ID del sistema comprado
        'cliente_nombre', // Nombre completo del cliente
        'cliente_email', // Correo electronico
        'cliente_telefono', // Telefono o WhatsApp
        'tipo_licencia', // Tipo de licencia seleccionada
        'tipo_comprobante', // boleta, factura o cotizacion
        'documento_numero', // DNI o RUC
        'razon_social', // Razon social o nombre registrado
        'direccion_fiscal', // Direccion fiscal
        'serie_correlativo', // Serie oficial B001-XXXXXX o F001-XXXXXX
        'servicios_adicionales', // Servicios extras agregados
        'precio_total', // Monto total en Soles
        'estado', // pendiente, en_proceso, completado, cancelado
        'observaciones' // Notas y comentarios
    ];

    // Relacion de pertenencia con el sistema web
    public function sistema(): BelongsTo
    {
        // Retorna la relacion con el modelo Sistema
        return $this->belongsTo(Sistema::class, 'sistema_id');
    }

    // Retorna el numero correlativo oficial del comprobante
    public function getNumeroComprobanteAttribute(): string
    {
        // Si ya tiene serie guardada la devuelve
        if (!empty($this->serie_correlativo)) {
            return $this->serie_correlativo; // Serie existente
        }
        // Determina el prefijo segun el tipo de comprobante
        $prefijo = ($this->tipo_comprobante === 'factura') ? 'F001' : 'B001'; // F001 para factura o B001 para boleta
        // Genera el correlativo con 6 digitos formateados
        return $prefijo . '-' . str_pad($this->id, 6, '0', STR_PAD_LEFT);
    }

    // Calcula el subtotal sin IGV (Base imponible de la venta)
    public function getSubtotalAttribute(): float
    {
        // Divide el precio total entre 1.18 para obtener base imponible
        return round($this->precio_total / 1.18, 2);
    }

    // Calcula el impuesto IGV (18%)
    public function getIgvAttribute(): float
    {
        // Resta la base imponible del total general
        return round($this->precio_total - $this->subtotal, 2);
    }
}
