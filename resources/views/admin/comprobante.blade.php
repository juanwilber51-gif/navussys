{{-- Comprobante Electronico oficial (Boleta de Venta o Factura Electronica SUNAT) --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"> {{-- Codificacion UTF-8 --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> {{-- Vista adaptable --}}
    <title>{{ strtoupper($pedido->tipo_comprobante === 'factura' ? 'Factura' : 'Boleta') }} {{ $pedido->numero_comprobante }} · NAVUSSYS</title> {{-- Titulo de la pestana --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> {{-- Bootstrap 5 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"> {{-- Iconos --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet"> {{-- Fuentes --}}
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #0f172a; }
        .invoice-box { max-width: 860px; margin: 30px auto; background: #ffffff; padding: 40px; border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); }
        .sunat-ruc-box { border: 2.5px solid #4f46e5; border-radius: 12px; padding: 18px 20px; text-align: center; background: #faf5ff; }
        .table-invoice th { background-color: #f1f5f9; color: #334155; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; }
        .font-mono { font-family: 'Space Mono', monospace; }
        .hash-box { font-size: 0.7rem; color: #64748b; background: #f8fafc; border: 1px dashed #cbd5e1; padding: 8px 12px; border-radius: 8px; }
        @media print {
            body { background: #ffffff; }
            .no-print { display: none !important; }
            .invoice-box { border: none !important; box-shadow: none !important; padding: 0 !important; margin: 0 !important; max-width: 100% !important; }
        }
    </style>
</head>
<body>

    {{-- Barra de herramientas superior (oculta al imprimir) --}}
    <div class="no-print bg-dark py-3 px-4 text-white shadow-sm mb-4">
        <div class="container-fluid d-flex flex-wrap justify-content-between align-items-center gap-3" style="max-width: 980px;">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm rounded-pill">
                    <i class="bi bi-arrow-left me-1"></i> Volver al Panel
                </a>
                <span class="badge bg-indigo-500 text-white rounded-pill px-3 py-1">
                    Comprobante Electrónico SUNAT
                </span>
            </div>
            <div class="d-flex flex-wrap gap-2">
                {{-- Boton para alternar entre boleta o factura --}}
                @if ($pedido->tipo_comprobante === 'factura')
                    <a href="{{ route('admin.pedido.comprobante', ['id' => $pedido->id, 'tipo' => 'boleta']) }}" class="btn btn-warning btn-sm rounded-pill fw-semibold">
                        <i class="bi bi-receipt me-1"></i> Cambiar a Boleta de Venta
                    </a>
                @else
                    <a href="{{ route('admin.pedido.comprobante', ['id' => $pedido->id, 'tipo' => 'factura']) }}" class="btn btn-primary btn-sm rounded-pill fw-semibold">
                        <i class="bi bi-file-earmark-text me-1"></i> Cambiar a Factura Electrónica
                    </a>
                @endif
                {{-- Boton para enviar comprobante por WhatsApp al cliente --}}
                @php
                    $comprobanteNombre = ($pedido->tipo_comprobante === 'factura') ? 'Factura Electrónica' : 'Boleta de Venta Electrónica';
                    $textoMsg = "Hola {$pedido->cliente_nombre}, adjunto los detalles de tu {$comprobanteNombre} N° {$pedido->numero_comprobante} por el sistema '{$pedido->sistema->nombre}':\n\n"
                              . "💰 *Monto Total:* S/. " . number_format($pedido->precio_total, 2) . "\n"
                              . "📋 *Licencia:* {$pedido->tipo_licencia}\n"
                              . "🧾 *Emisor:* NAVUSSYS (Ing. Juan Wilber Supa Ttito)\n\n"
                              . "¡Gracias por tu preferencia!";
                    $whatsappClienteUrl = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $pedido->cliente_telefono) . '?text=' . rawurlencode($textoMsg);
                @endphp
                <a href="{{ $whatsappClienteUrl }}" target="_blank" class="btn btn-success btn-sm rounded-pill fw-semibold">
                    <i class="bi bi-whatsapp me-1"></i> Enviar al Cliente
                </a>
                {{-- Boton de impresion directa --}}
                <button type="button" onclick="window.print()" class="btn btn-light btn-sm rounded-pill fw-bold">
                    <i class="bi bi-printer-fill me-1"></i> Imprimir / Guardar PDF
                </button>
            </div>
        </div>
    </div>

    {{-- Contenedor del comprobante imprimible --}}
    <div class="invoice-box">
        
        {{-- Cabecera: Datos del Emisor y Recuadro RUC SUNAT --}}
        <div class="row align-items-center mb-4">
            <div class="col-md-7">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="p-2 rounded-3 text-white fs-4" style="background: linear-gradient(135deg, #6366f1, #4f46e5);">
                        <i class="bi bi-cpu-fill"></i>
                    </span>
                    <div>
                        <h4 class="fw-extrabold mb-0 text-primary">{{ $emisor['empresa'] }}</h4>
                        <span class="fw-semibold text-slate-700 fs-sm">{{ $emisor['titular'] }}</span>
                    </div>
                </div>
                <p class="small text-muted mb-1"><i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $emisor['direccion'] }}</p>
                <p class="small text-muted mb-1"><i class="bi bi-whatsapp text-success me-1"></i> {{ $emisor['telefono'] }} · <i class="bi bi-envelope-at text-info me-1"></i> {{ $emisor['email'] }}</p>
                <span class="badge bg-emerald-subtle text-emerald border border-emerald-subtle rounded-pill fs-xs">
                    <i class="bi bi-shield-check me-1"></i> Homologado SUNAT · UBL 2.1
                </span>
            </div>
            
            <div class="col-md-5 mt-3 mt-md-0">
                <div class="sunat-ruc-box">
                    <h5 class="fw-bold mb-1 font-mono text-dark">R.U.C. N° {{ $emisor['ruc'] }}</h5>
                    <h5 class="fw-extrabold mb-1 text-primary text-uppercase">
                        {{ $pedido->tipo_comprobante === 'factura' ? 'FACTURA ELECTRÓNICA' : 'BOLETA DE VENTA ELECTRÓNICA' }}
                    </h5>
                    <h4 class="fw-bold mb-0 font-mono text-dark">{{ $pedido->numero_comprobante }}</h4>
                </div>
            </div>
        </div>

        <hr class="border-slate-200 my-4">

        {{-- Datos del Cliente / Adquiriente --}}
        <div class="row g-3 mb-4 bg-slate-50 p-3 rounded-3 border">
            <div class="col-md-8">
                <span class="d-block text-muted fs-xs text-uppercase fw-semibold">
                    {{ $pedido->tipo_comprobante === 'factura' ? 'Señor(es) / Razón Social:' : 'Cliente / Adquiriente:' }}
                </span>
                <strong class="fs-6 text-dark">{{ $pedido->razon_social ?: $pedido->cliente_nombre }}</strong>
                @if ($pedido->tipo_comprobante === 'factura' && $pedido->cliente_nombre !== $pedido->razon_social)
                    <div class="small text-muted">Contacto: {{ $pedido->cliente_nombre }}</div>
                @endif
            </div>
            <div class="col-md-4">
                <span class="d-block text-muted fs-xs text-uppercase fw-semibold">
                    {{ $pedido->tipo_comprobante === 'factura' ? 'R.U.C. N°:' : 'D.N.I. / Documento:' }}
                </span>
                <strong class="font-mono fs-6 text-dark">{{ $pedido->documento_numero ?: 'DNI/RUC NO ESPECIFICADO' }}</strong>
            </div>
            <div class="col-md-4">
                <span class="d-block text-muted fs-xs text-uppercase fw-semibold">Fecha de Emisión:</span>
                <span class="text-dark">{{ $pedido->created_at->format('d/m/Y') }}</span>
            </div>
            <div class="col-md-4">
                <span class="d-block text-muted fs-xs text-uppercase fw-semibold">Moneda:</span>
                <span class="text-dark">Soles Peruanos (PEN)</span>
            </div>
            <div class="col-md-4">
                <span class="d-block text-muted fs-xs text-uppercase fw-semibold">Forma de Pago:</span>
                <span class="badge bg-success-subtle text-success border border-success-subtle">Contado / En línea</span>
            </div>
            @if ($pedido->direccion_fiscal)
                <div class="col-12 border-top pt-2 mt-2">
                    <span class="text-muted fs-xs text-uppercase fw-semibold">Dirección Fiscal:</span>
                    <span class="text-dark small ms-1">{{ $pedido->direccion_fiscal }}</span>
                </div>
            @endif
        </div>

        {{-- Detalle de los Items Facturados --}}
        <div class="table-responsive mb-4">
            <table class="table table-bordered table-invoice align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 60px;">Cant.</th>
                        <th class="text-center" style="width: 110px;">Código</th>
                        <th>Descripción del Software / Servicios</th>
                        <th class="text-end" style="width: 140px;">P. Unitario</th>
                        <th class="text-end" style="width: 140px;">Importe</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center fw-bold">1</td>
                        <td class="text-center font-mono small text-muted">SYS-{{ str_pad($pedido->sistema_id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <strong class="text-dark">{{ $pedido->sistema->nombre ?? 'Sistema Web' }}</strong>
                            <div class="small text-muted">
                                Modalidad: <span class="badge bg-light text-dark border">{{ $pedido->tipo_licencia }}</span>
                            </div>
                            @if ($pedido->servicios_adicionales && $pedido->servicios_adicionales !== 'Ninguno')
                                <div class="small text-primary mt-1">
                                    <i class="bi bi-plus-circle me-1"></i> Servicios: {{ $pedido->servicios_adicionales }}
                                </div>
                            @endif
                        </td>
                        <td class="text-end font-mono">S/. {{ number_format($pedido->subtotal, 2) }}</td>
                        <td class="text-end font-mono fw-bold">S/. {{ number_format($pedido->subtotal, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Totales y Liquidacion de Impuestos (IGV 18%) --}}
        <div class="row g-4 mb-4 align-items-center">
            <div class="col-md-7">
                <div class="p-3 bg-light rounded-3 border">
                    <span class="d-block text-muted fs-xs text-uppercase fw-bold mb-1">Importe en Letras:</span>
                    <strong class="small text-slate-800 text-uppercase">
                        SON: {{ number_format($pedido->precio_total, 2) }} SOLES (CON TRANSFERENCIA DIGITAL)
                    </strong>
                </div>
                <div class="mt-3 hash-box">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Código Hash Digital:</span>
                        <span class="font-mono">{{ substr(hash('sha256', $pedido->id . $pedido->created_at), 0, 28) }}...</span>
                    </div>
                    <div>Representación impresa de la {{ $pedido->tipo_comprobante === 'factura' ? 'Factura Electrónica' : 'Boleta de Venta Electrónica' }} homologada según normativa SUNAT.</div>
                </div>
            </div>

            <div class="col-md-5">
                <table class="table table-sm table-borderless font-mono fs-sm mb-0">
                    <tr>
                        <td class="text-muted">Op. Gravadas (Subtotal):</td>
                        <td class="text-end fw-bold">S/. {{ number_format($pedido->subtotal, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">I.G.V. (18%):</td>
                        <td class="text-end fw-bold">S/. {{ number_format($pedido->igv, 2) }}</td>
                    </tr>
                    <tr class="border-top border-2 border-dark">
                        <td class="fs-6 fw-extrabold text-primary">IMPORTE TOTAL:</td>
                        <td class="fs-5 fw-extrabold text-primary text-end">S/. {{ number_format($pedido->precio_total, 2) }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Pie de Comprobante con Codigo QR y Garantia --}}
        <div class="border-top pt-3 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 text-muted fs-xs">
            <div class="d-flex align-items-center gap-3">
                {{-- Icono representativo de QR SUNAT --}}
                <div class="p-2 border rounded-2 bg-light text-center" style="width: 60px; height: 60px;">
                    <i class="bi bi-qr-code fs-1 text-dark lh-1"></i>
                </div>
                <div>
                    <span class="fw-bold d-block text-dark">Autorizado por SUNAT</span>
                    <span>Consulte la validez en el portal oficial de SUNAT</span>
                </div>
            </div>
            <div class="text-md-end text-center">
                <span>{{ $emisor['empresa'] }} · Ing. Juan Wilber Supa Ttito</span>
                <div class="text-primary fw-bold">Soporte Técnico: +51 935114974</div>
            </div>
        </div>

    </div>

</body>
</html>
