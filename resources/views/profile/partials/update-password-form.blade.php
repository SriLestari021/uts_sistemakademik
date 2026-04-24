<section>
    <header>
        <h2 style="font-size:22px; font-weight:700; color:#111827; margin:0;">
            Update Password
        </h2>

        <p style="margin-top:6px; font-size:14px; color:#64748b;">
            Ensure your account is using a long, random password to stay secure.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" style="margin-top:24px;">
        @csrf
        @method('put')

        <div style="margin-bottom:18px;">
            <label for="update_password_current_password" style="display:block; font-weight:600; color:#111827; margin-bottom:8px;">
                Current Password
            </label>
            <input id="update_password_current_password" name="current_password" type="password"
                autocomplete="current-password"
                style="width:100%; padding:12px 14px; border:1px solid #cbd5e1; border-radius:10px; background:white; color:#111827;">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div style="margin-bottom:18px;">
            <label for="update_password_password" style="display:block; font-weight:600; color:#111827; margin-bottom:8px;">
                New Password
            </label>
            <input id="update_password_password" name="password" type="password"
                autocomplete="new-password"
                style="width:100%; padding:12px 14px; border:1px solid #cbd5e1; border-radius:10px; background:white; color:#111827;">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div style="margin-bottom:24px;">
            <label for="update_password_password_confirmation" style="display:block; font-weight:600; color:#111827; margin-bottom:8px;">
                Confirm Password
            </label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                autocomplete="new-password"
                style="width:100%; padding:12px 14px; border:1px solid #cbd5e1; border-radius:10px; background:white; color:#111827;">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit"
            style="background:#2563eb; color:white; padding:10px 18px; border-radius:8px; border:none; font-weight:600;">
            Save
        </button>
    </form>
</section>