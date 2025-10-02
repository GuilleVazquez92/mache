<!-- resources/views/invoices/invoice.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: "terminus";
            font-size: 14px;
            margin: 0;
            padding: 0;
            text-align: left; /* 🔹 fuerza alineación izquierda */
        }
        table {
            width: 100%;
            border-collapse: collapse;
            overflow-wrap: break-word;
        }
        th, td {
            padding-top: 2mm;
            padding-bottom: 2mm;
            text-align: left;
            border-left: 0;
            border-right: 0;
        }
        .border-b {
            border-bottom: 1px solid #333;
        }
        .pb-1 { padding-bottom: 1mm; }
        .pt-0 { padding-top: 0; }
        .pb-0 { padding-bottom: 0; }
        .font-bold { font-weight: bold; }
        .invoice-header {
            text-align: left; /* 🔹 alineado a la izquierda */
            margin-bottom: 3mm;
        }
        .invoice-header h1 {
            font-size: 16px;
            margin-top: 3mm;
            text-align: left; /* 🔹 título a la izquierda */
        }
        .invoice-header p {
            font-size: 12px;
            margin: 0;
            text-align: left;
        }
        .invoice-footer {
            text-align: left; /* 🔹 pie a la izquierda */
            font-size: 10px;
            margin-top: 10mm;
        }
        .border-b-d {
            border-bottom: 1px dashed #999;
        }
        h2 {
            padding-top: 0.5mm;
            text-align: left; /* 🔹 título ticket a la izquierda */
            padding-bottom: 0mm;
            font-family: 'Courier New', Courier, monospace;
            font-size: 14px;
        }
        .p-x-1 { padding-left: 1mm; padding-right: 1mm; }
        .p-x-2 { padding-left: 2mm; padding-right: 2mm; }
        table th {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            text-align: left;
        }
        .mt-0 { margin-top: 0; }
    </style>
</head>
<body>
    <div class="invoice-header">
        <!-- <h1 style="margin-bottom:0; font-family: 'Courier New', Courier, monospace">
            {{$site_name}}
        </h1>
        <p>{{$site_description}}</p> -->
        <h1>Llamador : {{$order->call_number}}</h1>
        <h1>
            @if($order->order_type == 1)
                LOCAL
            @elseif($order->order_type == 2)
                DELIVERY
            @else
                -
            @endif
        </h1>

        <p>Dia: {{ $date }}</p>
        <p>Hora: {{ $time }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th class="p-x-1">CANT</th>
            </tr>
            <tr>
                <th class="border-b-d" colspan="4" style="height: 0; padding:0;"></th>
            </tr>
        </thead>
        <tbody>
            @php 
                $i = 0; 
                $total_price = 0;
                $total_tax = [];
                $grand_total = 0;
            @endphp
            @foreach($items as $item)
                @php $i++; @endphp
                <tr>
                    <td class="pb-1" colspan="4">{{ $item->product->name }}</td>
                </tr>
                <tr>
                    <td class="pt-0"></td>
                    <td class="pt-0">{{ $item['quantity'] }}</td>
                    @php 
                        $tax = $item['tax'];
                        $item_total = $item->price * $item->quantity;
                        $tax_amount = ($item_total * $tax) / 100;
                        $item_total_with_tax = $item_total + $tax_amount;
                        $total_price += $item_total;
                        $total_tax[$tax] = ($total_tax[$tax] ?? 0) + $tax_amount;
                        $grand_total += $item_total_with_tax;
                    @endphp
                </tr>
                <tr>
                    <td class="border-b-d" colspan="4" style="height: 0; padding:0;"></td>
                </tr>
            @endforeach
            
            <tr>
                <td colspan="4" style="padding-top:3mm; padding-bottom:0; font-size:16px">
                    DETALLE DE PEDIDO
                </td>
            </tr>
           <tr>
            <td colspan="4" style="padding-top:3mm; padding-bottom:0; font-size:16px;">
                {!! nl2br(wordwrap($order->description, 20, "\n", true)) !!}
            </td>
        </tr>


        </tbody>
    </table>

    <!-- <div class="invoice-footer">
        <p>Gracias por su compra!</p>
    </div> -->
</body>
</html>
