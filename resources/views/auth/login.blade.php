<x-guest-layout>
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-blue-700">Account access</p>
        <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">Welcome back</h2>
        <p class="mt-2 text-sm leading-6 text-slate-500">Sign in to continue to your HR workspace.</p>
    </div>

    @if (session('status'))
        <div role="status" class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email address</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="you@company.com"
                @if ($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif
                @class([
                    'block w-full rounded-xl border bg-white px-4 py-3.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4',
                    'border-red-300 focus:border-red-500 focus:ring-red-100' => $errors->has('email'),
                    'border-slate-200 focus:border-blue-600 focus:ring-blue-100' => ! $errors->has('email'),
                ])
            >
            <x-input-error :messages="$errors->get('email')" id="email-error" class="mt-2" />
        </div>

        <div x-data="{ showPassword: false }">
            <div class="mb-2 flex items-center justify-between gap-3">
                <label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="rounded text-sm font-semibold text-blue-700 transition hover:text-blue-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                        Forgot password?
                    </a>
                @endif
            </div>
            <div class="relative">
                <input
                    id="password"
                    name="password"
                    type="password"
                    :type="showPassword ? 'text' : 'password'"
                    required
                    autocomplete="current-password"
                    placeholder="Enter your password"
                    @if ($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif
                    @class([
                        'block w-full rounded-xl border bg-white py-3.5 pl-4 pr-20 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4',
                        'border-red-300 focus:border-red-500 focus:ring-red-100' => $errors->has('password'),
                        'border-slate-200 focus:border-blue-600 focus:ring-blue-100' => ! $errors->has('password'),
                    ])
                >
                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    :aria-pressed="showPassword"
                    :aria-label="showPassword ? 'Hide password' : 'Show password'"
                    class="absolute inset-y-0 right-0 inline-flex items-center rounded-r-xl px-4 text-xs font-bold text-slate-500 transition hover:text-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-blue-600"
                >
                    <span x-text="showPassword ? 'Hide' : 'Show'"></span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" id="password-error" class="mt-2" />
        </div>

        <div class="flex items-center pt-1">
            <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2.5 text-sm text-slate-600">
                <input id="remember_me" type="checkbox" name="remember" @checked(old('remember')) class="h-4 w-4 rounded border-slate-300 text-blue-700 shadow-sm focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                <span>Remember me</span>
            </label>
        </div>

        <button type="submit" class="group inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-blue-900/15 transition hover:bg-blue-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-200 active:translate-y-px">
            <span>Sign in</span>
            <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4.167 10h11.666m0 0L10 4.167M15.833 10 10 15.833" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
    </form>
</x-guest-layout>
