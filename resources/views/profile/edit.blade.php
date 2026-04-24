<x-app-layout>
    <div style="background:#f4f7ff; min-height:100vh; padding:40px; color:#111827;">
        <div style="max-width:900px; margin:0 auto;">

            <div style="margin-bottom:25px;">
                <h1 style="font-size:32px; font-weight:bold; margin:0;">Profile</h1>
                <p style="color:#64748b; margin-top:6px;">Kelola informasi akun kamu</p>
            </div>

            <div style="background:white; border-radius:18px; padding:28px; box-shadow:0 10px 25px rgba(0,0,0,0.06); margin-bottom:24px;">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div style="background:white; border-radius:18px; padding:28px; box-shadow:0 10px 25px rgba(0,0,0,0.06); margin-bottom:24px;">
                @include('profile.partials.update-password-form')
            </div>

            <div style="background:white; border-radius:18px; padding:28px; box-shadow:0 10px 25px rgba(0,0,0,0.06);">
                @include('profile.partials.delete-user-form')
            </div>

        </div>
    </div>
</x-app-layout>