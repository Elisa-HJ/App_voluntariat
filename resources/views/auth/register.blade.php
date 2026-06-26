<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-cover bg-center min-h-screen flex items-center justify-center"
      style="background-image: url('{{ asset('images/background.jpg') }}');">

<div class="w-full max-w-md bg-white/25 backdrop-blur-2xl border border-white/40 
            rounded-3xl shadow-[0_10px_40px_rgba(0,0,0,0.2)] p-10">

    <h2 class="text-3xl font-bold text-center mb-6 text-[#14213d]">Register</h2>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <label class="text-sm font-semibold text-[#294866]">Email</label>
            <input type="email" name="email" required
                class="w-full mt-1 rounded-full px-5 py-3 bg-white/70 border border-[#b9d4f0] focus:ring-2 focus:ring-[#8ec5ff]">
        </div>

        <div>
            <label class="text-sm font-semibold text-[#294866]">Tip cont</label>
            <select name="rol" required
                class="w-full mt-1 rounded-full px-5 py-3 bg-white/70 border border-[#b9d4f0]">
                <option value="">Selectează</option>
                <option value="volunteer">Persoană fizică</option>
                <option value="organization">Organizație</option>
            </select>
        </div>

        <div>
            <label class="text-sm font-semibold text-[#294866]">Parolă</label>
            <input type="password" name="password" required
                class="w-full mt-1 rounded-full px-5 py-3 bg-white/70 border border-[#b9d4f0] focus:ring-2 focus:ring-[#8ec5ff]">
        </div>

        <div>
            <label class="text-sm font-semibold text-[#294866]">Confirmă parola</label>
            <input type="password" name="password_confirmation" required
                class="w-full mt-1 rounded-full px-5 py-3 bg-white/70 border border-[#b9d4f0] focus:ring-2 focus:ring-[#8ec5ff]">
        </div>

        <button class="w-full bg-[#8ec5ff] text-white font-bold py-3 rounded-full hover:bg-[#76b7fb]">
            Creează cont
        </button>
    </form>

    <p class="text-center mt-6 text-sm text-[#516a85]">
        Ai deja cont?
        <a href="{{ route('login') }}" class="font-semibold underline text-[#3e6b99]">
            Login
        </a>
    </p>

</div>

</body>
</html>