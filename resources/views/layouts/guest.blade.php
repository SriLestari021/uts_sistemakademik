<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sistem Akademik') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body>
        <div style="min-height:100vh; background:#f4f7ff; display:flex; align-items:center; justify-content:center; padding:30px;">
            <div style="width:100%; max-width:430px;">

                <div style="text-align:center; margin-bottom:24px;">
                    <div style="width:78px; height:78px; border-radius:50%; background:#2563eb; display:flex; align-items:center; justify-content:center; margin:0 auto 14px auto;">
                        <svg width="38" height="38" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M20 21a8 8 0 0 0-16 0"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>

                    <h1 style="font-size:26px; font-weight:700; color:#111827; margin:0;">
                        Sistem Akademik
                    </h1>
                    <p style="color:#64748b; margin-top:6px;">
                        Silakan masuk ke akun kamu
                    </p>
                </div>

                <div style="background:white; border-radius:22px; padding:30px; box-shadow:0 12px 30px rgba(0,0,0,0.08);">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>