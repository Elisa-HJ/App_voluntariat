<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplicație Voluntariat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-cover bg-center"
      style="background-image: url('{{ asset('images/background.jpg') }}');">

    <div class="min-h-screen flex items-center justify-center px-8 bg-white/40 backdrop-blur-sm">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center max-w-6xl w-full">

            <!-- Partea stângă a paginii-->
            <div>
    <h1 class="text-5xl md:text-7xl font-extrabold mb-6 leading-snug text-[#14213d] tracking-tight">
        Bine ai venit <br> pe VibeCREW
    </h1>

    <p class="text-2xl md:text-4xl font-semibold text-[#2f5f9c] mb-8">
        Locul unde energia ta devine faptă bună!
    </p>

    <p class="text-base md:text-xl text-[#6b7f95] leading-relaxed max-w-md text-justify">
        VibeCrew aduce împreună voluntari și organizații într-o comunitate activă.
        Descoperă evenimente, implică-te și fă parte din schimbare.
        Alătură-te echipei noastre și hai să dăm un vibe mai bun lumii, împreună!
    </p>
</div>

            <!-- Partea dreaptă a paginii-->
            <div class="bg-white/25 backdrop-blur-2xl rounded-3xl shadow-xl p-10 border border-white/50">
                <h2 class="text-4xl font-extrabold mb-8 text-center text-[#14213d] tracking-tight">
                    Login
                </h2>

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block mb-2 text-sm font-semibold text-[#294866]">Email</label>
                        <input id="email" type="email" name="email" required autofocus
                               class="w-full rounded-full px-5 py-3 text-[#14213d] bg-[#f7fbff] border border-[#b9d4f0] focus:outline-none focus:ring-2 focus:ring-[#8ec5ff] focus:border-[#8ec5ff] transition">
                    </div>

                    <div>
                        <label for="password" class="block mb-2 text-sm font-semibold text-[#294866]">Parolă</label>
                        <input id="password" type="password" name="password" required
                               class="w-full rounded-full px-5 py-3 text-[#14213d] bg-[#f7fbff] border border-[#b9d4f0] focus:outline-none focus:ring-2 focus:ring-[#8ec5ff] focus:border-[#8ec5ff] transition">
                    </div>

                    <div class="flex items-center justify-between text-sm text-[#516a85]">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="remember" class="rounded border-[#a8c6e8] text-[#6aaee8] focus:ring-[#8ec5ff]">
                            <span>Ține-mă minte</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="hover:underline text-[#3e6b99] font-medium">
                                Ai uitat parola?
                            </a>
                        @endif
                    </div>

                    <button type="submit"
                            class="w-full bg-[#8ec5ff] text-white font-bold py-3 rounded-full hover:bg-[#76b7fb] transition shadow-md">
                        Login
                    </button>
                </form>

                <p class="text-center mt-6 text-sm text-[#516a85]">
                    Nu ai cont?
                    <a href="{{ route('register') }}" class="font-semibold underline text-[#3e6b99]">
                        Creează unul
                    </a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>