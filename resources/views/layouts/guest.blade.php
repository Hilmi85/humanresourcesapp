<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'HR System') }} | Secure access</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-900">
        <main class="relative isolate flex min-h-screen items-center justify-center overflow-hidden bg-slate-100 px-4 py-8 sm:px-8 lg:px-12">
            <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                <div class="absolute -left-40 -top-48 h-[32rem] w-[32rem] rounded-full bg-blue-200/60 blur-3xl"></div>
                <div class="absolute -bottom-56 -right-36 h-[34rem] w-[34rem] rounded-full bg-orange-100/70 blur-3xl"></div>
            </div>

            <section class="relative grid w-full max-w-6xl overflow-hidden rounded-[2rem] bg-white shadow-[0_32px_90px_-35px_rgba(15,23,42,0.32)] lg:min-h-[650px] lg:grid-cols-[0.92fr_1.08fr]">
                <aside class="relative hidden flex-col justify-between overflow-hidden bg-gradient-to-br from-[#111a49] via-[#172b68] to-[#264d9b] p-10 text-white sm:p-12 lg:flex">
                    <div class="pointer-events-none absolute -right-24 top-24 h-72 w-72 rounded-full border border-white/10" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -right-10 top-40 h-44 w-44 rounded-full border border-white/10" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -bottom-28 -left-24 h-80 w-80 rounded-full bg-blue-400/10 blur-2xl" aria-hidden="true"></div>

                    <div class="relative flex items-center gap-3">
                        <span class="flex h-14 w-14 items-center justify-center overflow-hidden rounded-2xl bg-white shadow-lg shadow-slate-950/10">
                            <img src="{{ asset('HR.png') }}" alt="" class="h-12 w-12 object-contain">
                        </span>
                        <div>
                            <p class="text-lg font-bold tracking-tight">HR System</p>
                            <p class="text-xs font-medium uppercase tracking-[0.2em] text-blue-100/75">People workspace</p>
                        </div>
                    </div>

                    <div class="relative max-w-md py-14">
                        <span class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/[0.15] bg-white/10 px-3 py-1.5 text-xs font-semibold tracking-wide text-blue-50">
                            <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                            YOUR TEAM, IN ONE PLACE
                        </span>
                        <h1 class="text-4xl font-semibold leading-tight tracking-tight xl:text-[2.7rem]">People operations, with a clearer view.</h1>
                        <p class="mt-5 max-w-sm text-base leading-7 text-blue-100/80">Manage your team, attendance, leave, and payroll from one focused workspace.</p>

                        <div class="mt-10 space-y-3">
                            <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/[0.07] px-4 py-3">
                                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-400/[0.15] text-orange-200" aria-hidden="true">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M14 3.13a4 4 0 0 1 0 7.75M14 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/></svg>
                                </span>
                                <span class="text-sm font-medium text-white/90">A clear view of your people</span>
                            </div>
                            <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/[0.07] px-4 py-3">
                                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-300/[0.15] text-blue-100" aria-hidden="true">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 16 2 2 4-4"/></svg>
                                </span>
                                <span class="text-sm font-medium text-white/90">Attendance, leave, and payroll</span>
                            </div>
                        </div>
                    </div>

                    <p class="relative text-xs text-blue-100/60">A calmer way to keep your team moving.</p>
                </aside>

                <div class="flex items-center justify-center px-6 py-9 sm:px-12 sm:py-12 lg:px-16">
                    <div class="w-full max-w-md">
                        <div class="mb-8 flex items-center gap-3 lg:hidden">
                            <span class="flex h-12 w-12 items-center justify-center overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                                <img src="{{ asset('HR.png') }}" alt="" class="h-10 w-10 object-contain">
                            </span>
                            <div>
                                <p class="font-bold tracking-tight text-slate-900">HR System</p>
                                <p class="text-xs text-slate-500">People workspace</p>
                            </div>
                        </div>

                        {{ $slot }}

                        <p class="mt-8 text-center text-xs leading-5 text-slate-400">Protected access for your HR workspace.</p>
                    </div>
                </div>
            </section>
        </main>
    </body>
</html>
