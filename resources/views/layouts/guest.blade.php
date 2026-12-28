<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#fcfcfa]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#fff293">

    <title>Login Admin — Don Dong</title>

    <!-- Favicon -->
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
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.5/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', Arial, sans-serif; color: #163d27; background-color: #fcfcfa; }
        .font-display { font-family: 'Outfit', 'Plus Jakarta Sans', Arial, sans-serif; }

        .auth-input {
            display: block !important;
            width: 100% !important;
            padding: 0.8rem 1rem 0.8rem 2.75rem !important;
            font-size: 0.9rem !important;
            line-height: 1.5 !important;
            border-radius: 6px !important;
            border: 1.5px solid #dce1d5 !important;
            background-color: #ffffff !important;
            color: #163d27 !important;
            transition: border-color 0.18s ease, box-shadow 0.18s ease !important;
        }

        .auth-input::placeholder {
            color: #747e72 !important;
        }

        .auth-input:focus {
            outline: none !important;
            border-color: #164b2d !important;
            background-color: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(22, 75, 45, 0.15) !important;
        }
    </style>
</head>
<body class="h-full antialiased text-[#163d27] bg-[#fcfcfa] selection:bg-[#fff293] selection:text-[#163d27]">
    {{ $slot }}
</body>
</html>
