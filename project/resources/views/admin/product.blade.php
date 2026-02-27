<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Products</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-5">

<div class="max-w-6xl mx-auto bg-white shadow-lg rounded-xl p-6">
    <h2 class="text-3xl font-bold text-center mb-6">All Products</h2>

    @if(session('success'))
        <div class="bg-green-200 p-3 rounded mb-4 text-green-800">{{ session('success') }}</div>
    @endif

    <table class="w-full border-collapse border border-gray-300">
        <thead>
            <tr class="bg-gray-200">
                <th class="border border-gray-300 p-2">#</th>
                <th class="border border-gray-300 p-2">Product Name</th>
                <th class="border border-gray-300 p-2">Description</th>
                <th class="border border-gray-300 p-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $index => $product)
            <tr class="text-center">
                <td class="border border-gray-300 p-2">{{ $index + 1 }}</td>
                <td class="border border-gray-300 p-2">{{ $product->product_name }}</td>
                <td class="border border-gray-300 p-2">{{ $product->product_description }}</td>
                <td class="border border-gray-300 p-2 space-x-2">
                    <a href="{{ route('product.show', $product->id) }}" 
                       class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">View</a>
                    <a href="{{ route('product.pdf', $product->id) }}" 
                       class="px-3 py-1 bg-gray-600 text-white rounded hover:bg-gray-700" target="_blank">PDF</a>
                    <form action="{{ route('product.delete', $product->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600"
                                onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>