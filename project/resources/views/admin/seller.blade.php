<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Seller</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-tr from-purple-600 to-indigo-700 min-h-screen flex items-center justify-center p-5">

    <div class="w-full max-w-4xl">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-800 text-white text-center py-6 text-3xl font-bold tracking-wide">
                Create New Seller
            </div>

            <!-- Form Container -->
            <div class="p-8 space-y-6">

                <!-- Alerts -->
                <div id="successMessage" class="hidden bg-green-100 text-green-800 p-3 rounded-lg border border-green-200 shadow"></div>
                <div id="errorMessage" class="hidden bg-red-100 text-red-800 p-3 rounded-lg border border-red-200 shadow"></div>

                <form id="sellerForm" class="space-y-6">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <input type="text" name="name" placeholder="Name" required class="w-full border p-3 rounded">
                        <!-- Email -->
                        <input type="email" name="email" placeholder="Email" required class="w-full border p-3 rounded">
                        <!-- Mobile -->
                        <input type="text" name="mobile_no" placeholder="Mobile No" required class="w-full border p-3 rounded">
                        <!-- Country -->
                        <input type="text" name="country" placeholder="Country" required class="w-full border p-3 rounded">
                        <!-- State -->
                        <input type="text" name="state" placeholder="State" required class="w-full border p-3 rounded">
                        <!-- Skills -->
                        <select name="skills[]" multiple class="w-full border p-3 rounded">
                            <option value="PHP">PHP</option>
                            <option value="Laravel">Laravel</option>
                            <option value="MySQL">MySQL</option>
                            <option value="JavaScript">JavaScript</option>
                        </select>
                        <!-- Password -->
                        <input type="password" name="password" placeholder="Password" required class="w-full border p-3 rounded">
                        <!-- Confirm Password -->
                        <input type="password" name="password_confirmation" placeholder="Confirm Password" required class="w-full border p-3 rounded">
                    </div>

                    <!-- Submit Button -->
                    <div class="text-center mt-6">
                        <button type="submit" class="px-8 py-3 bg-gradient-to-r from-green-400 to-teal-500 text-white font-semibold rounded-lg hover:scale-105 transform transition">
                            Create Seller
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JS for AJAX -->
    <script>
    document.getElementById('sellerForm').addEventListener('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);

        fetch("{{ route('admin.seller.register') }}", {
            method: "POST",
            headers: {
                "Accept": "application/json",
                "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            let successDiv = document.getElementById('successMessage');
            let errorDiv = document.getElementById('errorMessage');

            successDiv.classList.add('hidden');
            errorDiv.classList.add('hidden');

            if(data.status){
                successDiv.innerHTML = data.message;
                successDiv.classList.remove('hidden');
                this.reset();
            } else {
                let errors = '';
                if(data.errors){
                    for (const key in data.errors) {
                        errors += data.errors[key][0] + "<br>";
                    }
                }
                errorDiv.innerHTML = errors || data.message;
                errorDiv.classList.remove('hidden');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Something went wrong!');
        });
    });
    </script>

</body>
</html>