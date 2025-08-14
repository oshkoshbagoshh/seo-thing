<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SEO Service</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans text-gray-900">
<header class="bg-blue-600 text-white p-4 shadow-md">
    <div class="max-w-5xl mx-auto flex justify-between items-center">
        <h1 class="font-bold text-xl">SEO Service</h1>
        <nav>
            <a href="?page=home" class="mr-4 hover:underline">Home</a>
            <?php if (isLoggedIn()): ?>
            <a href="?page=dashboard" class="mr-4 hover:underline">Dashboard</a>
            <a href="?page=audit" class="mr-4 hover:underline">Run Audit</a>
            <a href="?page=logout" class="hover:underline">Logout</a>
            <?php else: ?>
            <a href="?page=register" class="mr-4 hover:underline">Register</a>
            <a href="?page=login" class="hover:underline">Login</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="max-w-5xl mx-auto p-6">
