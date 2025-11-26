<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
        }
        .mov-title {
            background: #ececec;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h2>Reporte de Productos y Movimientos</h2>

@foreach ($products as $product)

    <h3>{{ $product->name }} (ID: {{ $product->id }})</h3>
    <p><strong>Código:</strong> {{ $product->code }}</p>
    <p><strong>Cantidad en stock:</strong> {{ $product->ammount }}</p>
    <p><strong>Unidad:</strong> {{ $product->unit }}</p>
    <p><strong>Precio:</strong> {{ $product->price }}</p>

    <table>
        <thead>
            <tr class="mov-title">
                <th>ID Mov.</th>
                <th>Tipo</th>
                <th>Cantidad</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>

        @forelse ($product->movements as $mov)
            <tr>
                <td>{{ $mov->id }}</td>
                <td>{{ $mov->type }}</td>
                <td>{{ $mov->quantity }}</td>
                <td>{{ $mov->created_at->format('d/m/Y H:i') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" style="text-align:center;">Sin movimientos registrados</td>
            </tr>
        @endforelse

        </tbody>
    </table>

@endforeach

</body>
</html>

