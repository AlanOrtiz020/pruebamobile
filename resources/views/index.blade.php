<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <!-- Controla el viewport para pantallas móviles -->
    <meta name="viewport"
          content="width=device-width, initial-scale=1, viewport-fit=cover, user-scalable=no">
    <title>Mi App Base</title>
    <!-- Opcional: Tailwind CSS (si lo usas) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Asegura que el contenido no quede oculto por áreas seguras */
        body {
            padding-top: env(safe-area-inset-top);
            padding-bottom: env(safe-area-inset-bottom);
            padding-left: env(safe-area-inset-left);
            padding-right: env(safe-area-inset-right);
        }
    </style>
</head>
<body class="nativephp-safe-area bg-white text-gray-900">

    <!-- Cabecera fija -->
    <header class="fixed top-0 left-0 w-full bg-blue-600 text-white p-4 shadow">
        <h1 class="text-lg font-bold">Mi App Base</h1>
    </header>

    <!-- Contenido principal -->
    <main class="pt-16 p-4">
        <p class="text-base">¡Bienvenido a tu app móvil con NativePHP!</p>
        <!-- Ejemplo de navegación o UI aquí -->
        <livewire:camera-component />

        <livewire:example-dialog />

        <livewire:mobile-location />
    </main>

    <!-- Pie de página fijo -->
    <footer class="fixed bottom-0 left-0 w-full bg-gray-100 text-center p-2 text-sm">
        © 2026 Mi App
    </footer>

</body>
</html>
