<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#fcfcfa]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#fff293">

    <title>{{ config('app.name', 'Don Dong') }} — Admin CMS</title>

    <!-- Favicon (Matches Landing Page) -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('dondong/assets/logo_dondong_official_asli.svg') }}">
    <link rel="shortcut icon" href="{{ asset('dondong/assets/logo_dondong_official_asli.svg') }}">

    <!-- Google Fonts: Outfit & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Arial', 'sans-serif'],
                        display: ['Outfit', 'Plus Jakarta Sans', 'Arial', 'sans-serif'],
                    },
                    colors: {
                        dondong: {
                            green: '#164b2d',
                            dark: '#163d27',
                            muted: '#435a48',
                            hover: '#276541',
                            yellow: '#fff293',
                            pale: '#fffae3',
                            surface: '#f5f6ee',
                            footer: '#f0f2e8',
                            line: '#dce1d5',
                            focus: '#cf771b',
                        },
                        tropical: {
                            50: '#fffae3',
                            100: '#fff293',
                            200: '#dce1d5',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#276541',
                            600: '#164b2d',
                            700: '#164b2d',
                            800: '#163d27',
                            900: '#163d27',
                            950: '#0d2618',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.5/dist/cdn.min.js"></script>

    <style>
        :root {
            --dd-green: #164b2d;
            --dd-green-dark: #163d27;
            --dd-green-muted: #435a48;
            --dd-green-hover: #276541;
            --dd-yellow: #fff293;
            --dd-pale: #fffae3;
            --dd-surface: #f5f6ee;
            --dd-footer: #f0f2e8;
            --dd-line: #dce1d5;
            --dd-focus: #cf771b;
        }

        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', Arial, sans-serif; color: var(--dd-green-dark); background-color: #fcfcfa; }
        .font-display { font-family: 'Outfit', 'Plus Jakarta Sans', Arial, sans-serif; }

        /* Global Form Input Styles aligned with Don Dong Brand */
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="url"],
        input[type="search"],
        input[type="tel"],
        select,
        textarea {
            display: block;
            width: 100%;
            padding-top: 0.7rem;
            padding-bottom: 0.7rem;
            padding-left: 0.95rem;
            padding-right: 0.95rem;
            font-size: 0.875rem;
            line-height: 1.5;
            border-radius: 6px;
            border: 1.5px solid var(--dd-line);
            background-color: #ffffff;
            color: var(--dd-green-dark);
            box-shadow: 0 1px 2px 0 rgba(22, 61, 39, 0.04);
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="number"]:focus,
        input[type="url"]:focus,
        input[type="search"]:focus,
        input[type="tel"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--dd-green);
            box-shadow: 0 0 0 3px rgba(22, 75, 45, 0.16);
            background-color: #ffffff;
        }

        input[type="checkbox"] {
            width: 1.15rem;
            height: 1.15rem;
            border-radius: 4px;
            border: 1.5px solid var(--dd-line);
            color: var(--dd-green);
            cursor: pointer;
        }

        label {
            margin-bottom: 0.35rem;
            display: inline-block;
            color: var(--dd-green-dark);
        }

        /* Unify existing admin utility classes with Don Dong landing palette */
        .dondong-admin .bg-emerald-600 { background-color: var(--dd-green) !important; }
        .dondong-admin .hover\:bg-emerald-700:hover { background-color: var(--dd-green-hover) !important; }
        .dondong-admin .bg-slate-900 { background-color: var(--dd-green-dark) !important; }
        .dondong-admin .hover\:bg-black:hover { background-color: var(--dd-green-hover) !important; }
        .dondong-admin .text-emerald-600,
        .dondong-admin .text-emerald-700,
        .dondong-admin .text-emerald-800 { color: var(--dd-green) !important; }
        .dondong-admin .text-slate-900 { color: var(--dd-green-dark) !important; }
        .dondong-admin .text-slate-500,
        .dondong-admin .text-slate-600 { color: var(--dd-green-muted) !important; }
        .dondong-admin .border-slate-200,
        .dondong-admin .border-slate-200\/80 { border-color: var(--dd-line) !important; }
        .dondong-admin .bg-slate-50,
        .dondong-admin .bg-slate-50\/60,
        .dondong-admin .bg-slate-100,
        .dondong-admin .bg-slate-100\/80 { background-color: var(--dd-surface) !important; }
        .dondong-admin .bg-emerald-50 { background-color: var(--dd-pale) !important; }
        .dondong-admin .border-emerald-300,
        .dondong-admin .border-emerald-200 { border-color: var(--dd-line) !important; }
    </style>
</head>
<body class="dondong-admin h-full antialiased text-[#163d27] bg-[#fcfcfa] selection:bg-[#fff293] selection:text-[#163d27]">
    <div class="min-h-screen flex flex-col justify-between">
        <div>
            @include('layouts.navigation')

            <!-- Page Heading Header -->
            @if (isset($header))
                <header class="bg-[#fffae3] border-b border-[#dce1d5]">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content Slot -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <!-- Admin Global Footer (Matches Landing Page Footer) -->
        <footer class="py-5 px-4 sm:px-8 border-t border-[#e1e5d9] text-xs text-[#546452] bg-[#f0f2e8]">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <img src="{{ asset('dondong/assets/logo_hero_dong.svg') }}" alt="Don Dong" class="h-6 w-auto object-contain">
                    <span class="font-bold text-[#163d27]">Admin CMS</span>
                </div>
                <span>&copy; {{ date('Y') }} Don Dong Indonesia. All rights reserved.</span>
            </div>
        </footer>
    </div>
</body>
</html>
