<!DOCTYPE html>
<html>
<head>
    <title>Seller Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Welcome, {{ auth()->user()->name }}</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="bg-red-600 text-white px-4 py-2 rounded">Logout</button>
        </form>
    </div>

    <!-- Add Product Form -->
    <div class="bg-white p-6 rounded shadow mb-6">
        <h2 class="text-xl font-semibold mb-4">Add Product</h2>
        <form method="POST" action="{{ route('admin.product.add') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-2">
                <input type="text" name="product_name" placeholder="Product Name" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-2">
                <textarea name="product_description" placeholder="Product Description" class="w-full border p-2 rounded" required></textarea>
            </div>

            <div class="mb-2 brand-block">
                <input type="text" name="brand_name[]" placeholder="Brand Name" class="w-full border p-2 rounded mb-1">
                <input type="text" name="brand_detail[]" placeholder="Brand Detail" class="w-full border p-2 rounded mb-1">
                <input type="file" name="brand_image[]" class="w-full mb-1">
                <input type="number" name="brand_price[]" placeholder="Price" class="w-full border p-2 rounded mb-2">
            </div>

            <button type="button" id="addMoreBrand" class="mb-4 text-blue-600 underline">+ Add More Brands</button>

            <button class="bg-blue-600 text-white px-4 py-2 rounded">Add Product</button>
        </form>
    </div>

    <!-- Seller Products List -->
    <h2 class="text-2xl font-semibold mb-4">Your Products</h2>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white shadow rounded">
            <thead>
                <tr class="bg-gray-200">
                    <th class="py-2 px-4 border">ID</th>
                    <th class="py-2 px-4 border">Product Name</th>
                    <th class="py-2 px-4 border">Description</th>
                    <th class="py-2 px-4 border">Brands</th>
                    <th class="py-2 px-4 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td class="py-2 px-4 border">{{ $product->id }}</td>
                    <td class="py-2 px-4 border">{{ $product->product_name }}</td>
                    <td class="py-2 px-4 border">{{ $product->product_description }}</td>
                    <td class="py-2 px-4 border">
                        @php
                            $brands = json_decode($product->brands, true);
                        @endphp
                        @if($brands)
                            <ul>
                                @foreach($brands as $brand)
                                    <li class="mb-1">
                                        <strong>{{ $brand['brand_name'] ?? '-' }}</strong> - {{ $brand['detail'] ?? '-' }} - ₹{{ $brand['price'] ?? '-' }}
                                        @if(!empty($brand['image']))
                                            <img src="{{ asset('storage/' . $brand['image']) }}" alt="{{ $brand['brand_name'] }}" class="w-12 h-12 inline-block ml-2">
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                            <strong>Total Price:</strong> ₹{{ collect($brands)->sum('price') }}
                        @else
                            No Brands
                        @endif
                    </td>
                    <td class="py-2 px-4 border">
                        <!-- PDF Button -->
                        <a href="{{ route('product.pdf', $product->id) }}" class="bg-green-600 text-white px-3 py-1 rounded mb-1 inline-block">View PDF</a>

                        <!-- Delete Button -->
                        <form method="POST" action="{{ route('product.delete', $product->id) }}" class="inline-block" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-600 text-white px-3 py-1 rounded">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-2 px-4 border text-center">No products yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
            {{ $products->links() }}
        @endif
    </div>

    <script>
        const addMoreBtn = document.getElementById('addMoreBrand');
        addMoreBtn.addEventListener('click', function() {
            const container = document.createElement('div');
            container.classList.add('mb-2', 'brand-block');
            container.innerHTML = `
                <input type="text" name="brand_name[]" placeholder="Brand Name" class="w-full border p-2 rounded mb-1">
                <input type="text" name="brand_detail[]" placeholder="Brand Detail" class="w-full border p-2 rounded mb-1">
                <input type="file" name="brand_image[]" class="w-full mb-1">
                <input type="number" name="brand_price[]" placeholder="Price" class="w-full border p-2 rounded mb-2">
            `;
            addMoreBtn.before(container);
        });
    </script>
</body>
</html>