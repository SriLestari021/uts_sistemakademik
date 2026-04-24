<x-app-layout>
    <div style="background:#f4f7ff; min-height:100vh; padding:40px; color:#111827;">
        <div style="max-width:700px; margin:0 auto; background:white; border-radius:18px; padding:28px; box-shadow:0 10px 25px rgba(0,0,0,0.06);">

            <h2 style="font-size:24px; font-weight:bold; margin:0;">Tambah Jurusan</h2>
            <p style="color:#64748b; margin-top:6px; margin-bottom:25px;">Isi data jurusan baru</p>

            <form action="{{ route('jurusan.store') }}" method="POST">
                @csrf

                <div style="margin-bottom:18px;">
                    <label style="display:block; font-weight:600; margin-bottom:8px;">Nama Jurusan</label>
                    <input type="text" name="nama_jurusan"
                           style="width:100%; padding:12px 14px; border:1px solid #cbd5e1; border-radius:10px;">
                </div>

                <div style="margin-bottom:24px;">
                    <label style="display:block; font-weight:600; margin-bottom:8px;">Akreditasi</label>
                    <input type="text" name="akreditasi"
                           style="width:100%; padding:12px 14px; border:1px solid #cbd5e1; border-radius:10px;">
                </div>

                <div style="display:flex; gap:10px;">
                    <button type="submit"
                            style="background:#2563eb; color:white; padding:10px 18px; border-radius:8px; border:none; font-weight:600; cursor:pointer;">
                        Simpan
                    </button>

                    <a href="{{ route('jurusan.index') }}"
                       style="background:#e5e7eb; color:#111827; padding:10px 18px; border-radius:8px; text-decoration:none; font-weight:600;">
                        Kembali
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>