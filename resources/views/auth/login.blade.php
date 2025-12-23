<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - DompetKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
    <h2 class="text-2xl font-bold text-center mb-6 text-indigo-600">Login DompetKu</h2>

    @if(session('error'))
        <div class="mb-4 bg-red-100 text-red-700 p-3 rounded">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ url('/login') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium">Email</label>
            <input type="email" name="email"
                   class="w-full border rounded p-2 mt-1"
                   placeholder="admin@dompetku.com">
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium">Password</label>
            <input type="password" name="password"
                   class="w-full border rounded p-2 mt-1"
                   placeholder="admin">
        </div>

        <button type="submit"
                class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
            Login
        </button>
    </form>
</div>

</body>
</html>
