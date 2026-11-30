
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <style>
        @page {
            margin: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9px;
            color: #222222;
            margin: 0;
            padding: 12px;
        }

        .center {
            text-align: center;
        }

        .logo {
            width: 65px;
            height: 65px;
        }

        .muted {
            color: #666666;
        }

        .separator {
            border-top: 1px dashed #777777;
            margin: 10px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 3px 0;
            vertical-align: top;
        }

        .right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .total {
            font-size: 14px;
            font-weight: bold;
        }

        .extra {
            padding-left: 8px;
            color: #555555;
            font-size: 8px;
        }

        .small {
            font-size: 8px;
        }
    </style>
</head>

<body>
    <header class="center">
        @if ($logo)
            <img src="{{ $logo }}" class="logo" alt="La Esperanza">
        @endif

        <h2 style="margin: 5px 0;">La Esperanza</h2>
        <p class="muted" style="margin: 0;">Comprobante de pedido</p>

        <p class="bold" style="margin: 8px 0;">
            Pedido #{{ $order->number }}
        </p>

        <p class="small muted" style="margin: 0;">
            {{ $order->created_at->timezone(config('app.timezone'))->format('d/m/Y h:i A') }}
        </p>
    </header>

    <div class="separator"></div>

    <section>
        @if ($order->customer_name)
            <p><strong>Cliente:</strong> {{ $order->customer_name }}</p>
        @endif

        @if ($order->phone)
            <p><strong>Teléfono:</strong> {{ $order->phone }}</p>
        @endif

        <p>
            <strong>Modalidad:</strong>
            @if ($order->service === 'dine_in')
                Comer aquí
            @elseif ($order->service === 'pickup')
                Ir a buscar
            @else
                A domicilio
            @endif
        </p>

        @if ($order->service === 'dine_in' && $order->table_number)
            <p><strong>Mesa:</strong> {{ $order->table_number }}</p>
        @endif

        @if ($order->service === 'delivery' && $order->address)
            <p><strong>Dirección:</strong> {{ $order->address }}</p>
        @endif
    </section>

    <div class="separator"></div>

    <section>
        <p class="bold">DETALLE DEL PEDIDO</p>

        <table>
            @foreach ($order->items as $item)
                <tr>
                    <td style="width: 75%;">
                        <strong>{{ $item->quantity }} x {{ $item->product_name }}</strong>
                    </td>

                    <td class="right">
                        {{ '$' . number_format((float) $item->line_total, 2) }}
                    </td>
                </tr>

                <tr>
                    <td colspan="2" class="small muted">
                        {{ $item->variant_name }}
                    </td>
                </tr>

                @foreach ($item->extras as $extra)
                    <tr>
                        <td colspan="2" class="extra">
                            + {{ $extra->extra_name }}
                            ({{ '$' . number_format((float) $extra->extra_price, 2) }})
                        </td>
                    </tr>
                @endforeach
            @endforeach
        </table>

        @if ($order->notes)
            <p style="margin-top: 10px;">
                <strong>Notas:</strong> {{ $order->notes }}
            </p>
        @endif
    </section>

    <div class="separator"></div>

    <footer>
        <table>
            <tr>
                <td>Subtotal</td>
                <td class="right">
                    {{ '$' . number_format((float) $order->subtotal, 2) }}
                </td>
            </tr>

            @if ($order->service === 'delivery')
                <tr>
                    <td>Envío</td>
                    <td class="right">
                        {{ '$' . number_format((float) $order->shipping_cost, 2) }}
                    </td>
                </tr>
            @endif

            <tr>
                <td class="total" style="padding-top: 8px;">TOTAL</td>
                <td class="right total" style="padding-top: 8px;">
                    {{ '$' . number_format((float) $order->total, 2) }}
                </td>
            </tr>
        </table>

        <div class="separator"></div>

        <p class="center bold">¡Gracias por tu pedido!</p>
        <p class="center small muted">La Esperanza</p>
    </footer>
</body>
</html>
