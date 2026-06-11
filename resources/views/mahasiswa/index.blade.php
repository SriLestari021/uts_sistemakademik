<x-app-layout>
    <div style="background:#f4f7ff; min-height:100vh; padding:40px; color:#111827;">
        <div style="max-width:1100px; margin:0 auto; background:white; border-radius:18px; padding:28px; box-shadow:0 10px 25px rgba(0,0,0,0.06);">

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
                <div>
                    <h2 style="font-size:24px; font-weight:bold; margin:0;">Data Mahasiswa</h2>
                    <p style="color:#64748b; margin-top:6px;">Kelola data mahasiswa</p>
                </div>

                <a href="{{ route('mahasiswa.create') }}"
                   style="background:#2563eb; color:white; padding:10px 18px; border-radius:8px; text-decoration:none; font-weight:600;">
                    + Tambah Mahasiswa
                </a>
            </div>

            <table style="width:100%; border-collapse:collapse; font-size:15px;">
                <thead>
                    <tr style="background:#f1f5f9; color:#475569;">
                        <th style="padding:14px; text-align:center; width:70px;">No</th>
                        <th style="padding:14px; text-align:left; width:220px;">NIM</th>
                        <th style="padding:14px; text-align:left;">Nama</th>
                        <th style="padding:14px; text-align:left; width:220px;">Jurusan</th>
                        <th style="padding:14px; text-align:center; width:180px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($mahasiswas as $m)
                    <tr style="border-bottom:1px solid #e5e7eb;">
                        <td style="padding:14px; text-align:center;">{{ $loop->iteration }}</td>
                        <td style="padding:14px;">{{ $m->nim }}</td>
                        <td style="padding:14px; font-weight:600;">{{ $m->nama }}</td>
                        <td style="padding:14px;">{{ $m->jurusan->nama_jurusan ?? '-' }}</td>
                        <td style="padding:14px; text-align:center; white-space:nowrap;">
                            <a href="{{ route('mahasiswa.edit', $m->id_mahasiswa) }}"
                               style="border:1px solid #2563eb; color:#2563eb; padding:6px 12px; border-radius:6px; text-decoration:none; margin-right:6px;">
                                Edit
                            </a>

                            <form action="{{ route('mahasiswa.destroy', $m->id_mahasiswa) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Yakin hapus data?')"
                                        style="border:1px solid #ef4444; color:#ef4444; background:white; padding:6px 12px; border-radius:6px; cursor:pointer;">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</x-app-layout>

<a href="{{ route('mahasiswa.print') }}" target="_blank"
   Export PDF
</a>

<a href="{{ url('mahasiswa/export.csv') }}" target="_blank"
   Export Excel
</a>
</body>
</html>