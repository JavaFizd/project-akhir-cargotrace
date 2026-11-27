<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Forbidden — CargoTrace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ocean-backdrop flex min-h-screen items-center justify-center p-6 text-slate-100">
    <div class="glass-panel max-w-md rounded-3xl p-8 text-center">
        <span class="notranslate inline-block rounded-full border border-rose-400/40 bg-rose-500/20 px-3 py-1 text-xs font-bold text-rose-300">403 FORBIDDEN</span>
        <h1 class="mt-4 text-2xl font-extrabold text-white">Access Restricted by RBAC Policy</h1>
        <p class="mt-2 text-sm text-slate-300">Your current role does not have server-side permission to access this resource or another customer's shipment.</p>
        <div class="mt-6 flex justify-center gap-3">
            <a href="{{ route('dashboard') }}" class="btn-electric">Return to Dashboard</a>
        </div>
    </div>
</body>
</html>
