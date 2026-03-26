<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        /* 80mm printer configuration */
        @page {
            margin: 0;
            size: 80mm 200mm; 
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 72mm; /* Standard printable area for 80mm paper */
            margin: 0 auto;
            padding: 2mm; /* Reduced padding from 5mm */
            font-size: 11px; /* Slightly smaller base font */
            color: #000;
            background: #fff;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .bold { font-weight: bold; }
        
        /* Headers */
        .header { margin-bottom: 3mm; border-bottom: 1px dashed #000; padding-bottom: 2mm; }
        .store-name { font-size: 14px; font-weight: bold; display: block; margin-bottom: 1mm; }
        
        /* Typography specifics */
        p { margin: 1mm 0; line-height: 1.1; }
        
        .client-info p { margin: 1px 0; font-size: 10px; }
        
        /* Compact table for 48mm area */
        .items { width: 100%; border-collapse: collapse; margin: 3mm 0; font-size: 10px; }
        .items th { border-bottom: 1px dashed #000; text-align: left; padding: 1mm 0; }
        .items td { padding: 1mm 0; vertical-align: top; }
        
        /* Column sizing for 80mm */
        .col-prod { width: 60%; }
        .col-cant { width: 10%; text-align: center;}
        .col-total { width: 30%; text-align: right;}
        
        .total-section { border-top: 1px dashed #000; padding-top: 2mm; margin-top: 2mm; font-size: 12px; }
        
        /* Footer details */
        .footer { margin-top: 4mm; border-top: 1px dashed #000; padding-top: 2mm; font-size: 9px; }
        .payment-info { margin-top: 3mm; font-size: 10px; }
        
        .reference-box { border: 1px dashed #000; padding: 2mm; margin-top: 2mm; text-align: center; background: #f9f9f9; }
        .reference-text { font-size: 14px; margin: 1mm 0; font-weight: bold; letter-spacing: 1px; }

        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print(); setTimeout(() => { window.close() }, 500);">
    <div class="header text-center">
        <span class="store-name">JOSE LUIS STORE</span>
        <p>Garantía de Calidad</p>
        <p>Fecha: {{ $order->created_at->format('d/m/y H:i') }}</p>
        <p>Ticket: #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
    </div>

    <div class="client-info">
        <p>Cli: {{ Str::limit($order->user->name, 20) }}</p>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th class="col-prod">Prod</th>
                <th class="col-cant">Ct</th>
                <th class="col-total">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td class="col-prod">{{ Str::limit($item->product->name, 12, '') }}</td>
                <td class="col-cant">{{ $item->quantity }}</td>
                <td class="col-total">${{ rtrim(rtrim(number_format($item->price * $item->quantity, 2), '0'), '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-section">
        <div class="bold text-right">TOT: ${{ number_format($order->total, 2) }}</div>
    </div>

    <div class="payment-info">
        <p>Pago: {{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}</p>
        
        @if($order->payment_method === 'bank_reference')
            <div class="reference-box text-center">
                <p class="bold" style="font-size: 9px;">REF BANCARIA</p>
                <div class="reference-text">{{ $order->reference }}</div>
            </div>
        @elseif($order->payment_id)
            <p style="word-wrap: anywhere; font-size: 9px;">ID: {{ $order->payment_id }}</p>
        @endif
    </div>

    <div class="footer text-center">
        <p>¡Gracias por tu compra!</p>
        <p>Conserva tu ticket.</p>
    </div>

    <div class="no-print text-center" style="margin-top: 10mm;">
        <p style="font-size: 10px; color: gray;">Impresión optimizada para 80mm.</p>
        <button onclick="window.close()" style="padding: 10px; cursor: pointer; width: 100%;">Cerrar</button>
    </div>
</body>
</html>
