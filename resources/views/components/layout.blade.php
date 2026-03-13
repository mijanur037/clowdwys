<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Document</title>
</head>
<body class="bg-gray-900 text-white">
    <div class="flex flex-col items-center justify-center h-screen">
        
        {{ $slot }}
    </div>
    
</body>
</html>