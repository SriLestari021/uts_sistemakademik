<x-guest-layout>
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label for="email" style="display:block; font-weight:600; color:#111827; margin-bottom:8px;">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                style="width:100%; padding:12px 14px; border:1px solid #cbd5e1; border-radius:10px; background:white; color:#111827;">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div style="margin-top:18px;">
            <label for="password" style="display:block; font-weight:600; color:#111827; margin-bottom:8px;">Password</label>
            <input id="password" type="password" name="password" required
                style="width:100%; padding:12px 14px; border:1px solid #cbd5e1; border-radius:10px; background:white; color:#111827;">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div style="margin-top:16px;">
            <label style="display:flex; align-items:center; gap:8px; color:#64748b;">
                <input type="checkbox" name="remember">
                Remember me
            </label>
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:24px;">
            <a href="{{ route('register') }}" style="color:#2563eb; font-weight:600; text-decoration:none;">
                Register
            </a>

            <button type="submit" style="background:#2563eb; color:white; padding:10px 20px; border:none; border-radius:10px; font-weight:700; cursor:pointer;">
                Login
            </button>
        </div>
    </form>
</x-guest-layout>