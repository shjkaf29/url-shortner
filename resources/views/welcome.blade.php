<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>URL Shortener</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white shadow-lg rounded-xl p-8 max-w-lg w-full">
        <h1 class="text-3xl font-bold text-center text-gray-800 mb-6">URL Shortener</h1>
        <p class="text-center text-gray-500 mb-6">Enter your long URL to get a short link instantly</p>
        
        <form id="shortenForm" class="flex flex-col gap-4">
            <input type="url" name="original_url" placeholder="Enter your long URL" required
                class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit"
                class="bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition duration-300">Shorten URL</button>
        </form>

        <div id="result" class="mt-6 hidden bg-gray-50 p-4 rounded-lg border border-gray-200">
            <p class="text-gray-700 break-all"><strong>Short URL:</strong> 
                <a href="#" id="shortUrl" class="text-blue-600 underline" target="_blank"></a>
            </p>
            <button id="copyBtn" class="mt-2 bg-green-500 text-white py-1 px-3 rounded hover:bg-green-600 transition">Copy</button>
        </div>
    </div>

    <script>
        const form = document.getElementById('shortenForm');
        const resultDiv = document.getElementById('result');
        const shortUrlEl = document.getElementById('shortUrl');
        const copyBtn = document.getElementById('copyBtn');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const response = await fetch("{{ route('url.short') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token
                },
                body: formData
            });

            const data = await response.json();

            if(data.short_url){
                shortUrlEl.href = data.short_url;
                shortUrlEl.textContent = data.short_url;
                resultDiv.classList.remove('hidden');
            } else {
                alert('Failed to shorten URL.');
            }
        });

        copyBtn.addEventListener('click', () => {
            navigator.clipboard.writeText(shortUrlEl.textContent);
            alert('Short URL copied to clipboard!');
        });
    </script>

</body>
</html>
