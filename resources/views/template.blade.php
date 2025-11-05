<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moodies Brownies-Company Profile</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-white font-sans flex flex-col min-h-screen" >

    <header class="bg-white shadow-md sticky top-0 z-50">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#" class="text-2xl font-bold text-pink-700">Moodies Brownies</a>
            <div class="hidden md:flex space-x-6">
                <a href="/" class="text-gray-600 hover:text-indigo-600">Home</a>
                <a href="/about" class="text-gray-600 hover:text-indigo-600">About</a>
                <a href="/contact" class="text-gray-600 hover:text-indigo-600">Contact</a>
                <a href="/login" class="text-gray-600 hover:text-indigo-600">Login</a>
            </div>
            </nav>
    </header>
<main class="flex-grow">
    @yield('content')
</main>
    
      <footer class="bg-gray-800 text-white py-6">
    <div class="container mx-auto px-6 text-center">
        <p>&copy; 2025 Nama Perusahaan. Seluruh Hak Cipta Dilindungi.</p>
    </div>
</footer>
</body>