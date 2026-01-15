<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido a MediPro</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* Fondo con Mesh Gradient dinámico */
        body {
            background-color: #f8fafc;
            background-image:
                radial-gradient(at 0% 0%, rgba(59, 130, 246, 0.12) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(139, 92, 246, 0.1) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(16, 185, 129, 0.08) 0px, transparent 50%);
            min-height: 100vh;
            overflow: hidden;
        }

        /* Glassmorphism mejorado para las tarjetas */
        .glass-card {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(12px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.7);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
            transition: all 0.4s ease;
        }

        .glass-card:hover {
            transform: translateY(-8px);
            background: rgba(255, 255, 255, 0.8);
            box-shadow: 0 20px 40px rgba(59, 130, 246, 0.08);
        }

        /* Gradiente de texto con sintaxis v4 */
        .text-welcome {
            background: linear-gradient(to right, #6366f1, #3b82f6, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 4px 10px rgba(99, 102, 241, 0.1));
        }
    </style>
</head>
<body class="flex items-center justify-center p-4">

    <div class="absolute top-0 left-0 w-full h-full -z-10 overflow-hidden">
        <div class="absolute -top-20 -left-20 w-96 h-96 bg-blue-100/50 rounded-full blur-3xl opacity-60"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-100/40 rounded-full blur-3xl opacity-60"></div>
    </div>

    <main class="text-center w-full max-w-2xl">

        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50/80 border border-blue-100 mb-8">
            <span class="w-2 h-2 rounded-full bg-blue-500 shadow-[0_0_8px_rgba(59,130,246,0.5)]"></span>
            <span class="text-[10px] font-black text-blue-600 uppercase tracking-widest">Medipro Engine v4.0</span>
        </div>

        <h1 class="text-7xl md:text-8xl font-black tracking-tighter text-welcome mb-4 italic">
            Bienvenido
        </h1>

        <p class="text-slate-400 text-lg md:text-xl font-medium tracking-wide mb-16">
            ¿QUÉ DESEA REALIZAR <span class="text-slate-900 font-extrabold">HOY</span>?
        </p>

        <div class="flex flex-wrap justify-center gap-10">

            <a href="/ventana" class="glass-card group rounded-[3rem] p-8 w-52 h-64 flex flex-col items-center justify-between">
                <div class="w-24 h-24 rounded-3xl flex items-center justify-center shadow-2xl transition-transform group-hover:scale-110"
                     style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                    <img src="{{ asset('img/ventana.svg') }}" class="w-12 h-12 brightness-0 invert" alt="Ventana">
                </div>
                <div class="mb-2">
                    <span class="block text-xl font-bold text-slate-800">Ventana</span>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">Sistemas Nova</span>
                </div>
            </a>

            <a href="/puerta" class="glass-card group rounded-[3rem] p-8 w-52 h-64 flex flex-col items-center justify-between">
                <div class="w-24 h-24 rounded-3xl flex items-center justify-center shadow-2xl transition-transform group-hover:scale-110"
                     style="background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);">
                    <img src="{{ asset('img/puerta.svg') }}" class="w-12 h-12 brightness-0 invert" alt="Puerta">
                </div>
                <div class="mb-2">
                    <span class="block text-xl font-bold text-slate-800">Puerta</span>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">Serie Batiente</span>
                </div>
            </a>

        </div>

        <footer class="mt-24">
            <div class="flex items-center justify-center gap-4">
                <div class="h-px w-12 bg-slate-200"></div>
                <p class="text-[11px] font-bold uppercase tracking-[0.4em] text-slate-300">
                    Designed by <span class="text-blue-400/80">Jhon Rosales</span>
                </p>
                <div class="h-px w-12 bg-slate-200"></div>
            </div>
        </footer>

    </main>

</body>
</html>
