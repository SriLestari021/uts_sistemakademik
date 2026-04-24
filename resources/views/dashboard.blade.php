<x-app-layout>
    <div style="background:#f4f7ff; min-height:100vh; padding:50px; color:#111827;">

        <div style="max-width:1100px; margin:0 auto;">
            <h1 style="font-size:36px; font-weight:bold; margin-bottom:8px;">
                Dashboard
            </h1>

            <p style="color:#64748b; margin-bottom:35px; font-size:18px;">
                Selamat datang di Sistem Akademik 👋
            </p>

            <div style="display:flex; gap:25px; justify-content:center; flex-wrap:wrap;">

                <div style="background:#2563eb; color:white; width:300px; padding:30px; border-radius:24px; box-shadow:0 10px 25px rgba(37,99,235,0.25);">
                    <p style="font-size:17px; margin:0;">Total Jurusan</p>
                    <h2 style="font-size:52px; margin:25px 0 10px 0; font-weight:bold;">
                        {{ $jumlahJurusan ?? 0 }}
                    </h2>
                    <p style="margin:0; color:#dbeafe;">Data jurusan tersimpan</p>
                </div>

                <div style="background:#2563eb; color:white; width:300px; padding:30px; border-radius:24px; box-shadow:0 10px 25px rgba(37,99,235,0.25);">
                    <p style="font-size:17px; margin:0;">Total Mahasiswa</p>
                    <h2 style="font-size:52px; margin:25px 0 10px 0; font-weight:bold;">
                        {{ $jumlahMahasiswa ?? 0 }}
                    </h2>
                    <p style="margin:0; color:#dbeafe;">Data mahasiswa tersimpan</p>
                </div>

                <div style="background:#2563eb; color:white; width:300px; padding:30px; border-radius:24px; box-shadow:0 10px 25px rgba(37,99,235,0.25);">
                    <p style="font-size:17px; margin:0;">Total Matakuliah</p>
                    <h2 style="font-size:52px; margin:25px 0 10px 0; font-weight:bold;">
                        {{ $jumlahMatakuliah ?? 0 }}
                    </h2>
                    <p style="margin:0; color:#dbeafe;">Data matakuliah tersimpan</p>
                </div>

            </div>
        </div>

    </div>
</x-app-layout>