<section>
    <header>
        <h2 style="font-size:22px; font-weight:700; color:#111827; margin:0;">
            Profile Information
        </h2>

        <p style="margin-top:6px; font-size:14px; color:#64748b;">
            Update your account's profile information and email address.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" style="margin-top:24px;">
        @csrf
        @method('patch')

        <div style="margin-bottom:18px;">
            <label for="name" style="display:block; font-weight:600; color:#111827; margin-bottom:8px;">
                Name
            </label>

            <input id="name" name="name" type="text"
                value="{{ old('name', $user->name) }}"
                required autofocus autocomplete="name"
                style="width:100%; padding:12px 14px; border:1px solid #cbd5e1; border-radius:10px; background:white; color:#111827;">

            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div style="margin-bottom:24px;">
            <label for="email" style="display:block; font-weight:600; color:#111827; margin-bottom:8px;">
                Email
            </label>

            <input id="email" name="email" type="email"
                value="{{ old('email', $user->email) }}"
                required autocomplete="username"
                style="width:100%; padding:12px 14px; border:1px solid #cbd5e1; border-radius:10px; background:white; color:#111827;">

            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div style="margin-top:10px;">
                    <p style="font-size:14px; color:#374151;">
                        Your email address is unverified.

                        <button form="send-verification"
                            style="background:none; border:none; color:#2563eb; text-decoration:underline; cursor:pointer;">
                            Click here to re-send the verification email.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p style="margin-top:8px; font-size:14px; font-weight:600; color:#16a34a;">
                            A new verification link has been sent to your email address.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div style="display:flex; align-items:center; gap:12px;">
            <button type="submit"
                style="background:#2563eb; color:white; padding:10px 18px; border-radius:8px; border:none; font-weight:600; cursor:pointer;">
                Save
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    style="font-size:14px; color:#64748b;"
                >
                    Saved.
                </p>
            @endif
        </div>
    </form>
</section>