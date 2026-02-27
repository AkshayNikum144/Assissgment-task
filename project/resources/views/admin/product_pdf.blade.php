<!DOCTYPE html>
<html>
<head>
    <title>Product PDF</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background: #eee; }
        img { max-width: 100px; max-height: 100px; }
    </style>
</head>
<body>
    <h1>Product: {{ $product->product_name }}</h1>
    <p>{{ $product->product_description }}</p>

    <h2>Brands</h2>
    <table>
        <thead>
            <tr>
                <th>Brand Name</th>
                <th>Detail</th>
                <th>Price</th>
                <th>Image</th>
            </tr>
        </thead>
        <tbody>
            @foreach($brands as $brand)
            <tr>
                <td>{{ $brand['brand_name'] ?? '-' }}</td>
                <td>{{ $brand['detail'] ?? '-' }}</td>
                <td>₹{{ $brand['price'] ?? '-' }}</td>
                <td>
                    @if(!empty($brand['image']))
                        <img src="{{ public_path('storage/' . $brand['image']) }}" alt="{{ $brand['brand_name'] }}">
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Total Price: ₹{{ $totalPrice }}</h3>
</body>
</html>