<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-5">

    <div class="bg-white shadow-lg rounded-xl w-full max-w-3xl p-8">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">Add Product</h2>

        <form action="{{ route('product.add') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label class="block text-gray-700 font-semibold mb-1">Product Name</label>
                <input type="text" name="product_name" placeholder="Enter product name" required
                       class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-1">Product Description</label>
                <textarea name="product_description" placeholder="Enter product description" required
                          class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none h-28"></textarea>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Brands (Multiple)</label>
                <div id="brandContainer" class="space-y-4"></div>
                <button type="button" onclick="addBrand()" 
                        class="mt-2 px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
                    + Add Brand
                </button>
            </div>

            <div class="text-center">
                <button type="submit" 
                        class="mt-4 px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                    Submit Product
                </button>
            </div>
        </form>
    </div>

    <script>
        let brandIndex = 0;

        function addBrand() {
            const html = `
            <div class="brand-block border border-gray-300 rounded-lg p-4 bg-gray-50 shadow-sm space-y-2">
                <div>
                    <label class="block text-gray-700 font-semibold">Brand Name</label>
                    <input type="text" name="brands[${brandIndex}][brand_name]" placeholder="Brand Name" required
                           class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-green-400 outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold">Price</label>
                    <input type="number" name="brands[${brandIndex}][price]" placeholder="Price" min="0" required
                           class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-green-400 outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold">Detail</label>
                    <input type="text" name="brands[${brandIndex}][detail]" placeholder="Detail" required
                           class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-green-400 outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold">Image</label>
                    <input type="file" name="brands[${brandIndex}][image]" accept="image/*" required
                           class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-green-400 outline-none">
                </div>
            </div>`;
            document.getElementById('brandContainer').insertAdjacentHTML('beforeend', html);
            brandIndex++;
        }
    </script>
</body>
</html>