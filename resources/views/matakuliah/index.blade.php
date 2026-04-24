<x-app-layout>
    <div style="background:#f4f7ff; min-height:100vh; padding:40px; color:#111827;">
        <div style="max-width:1100px; margin:0 auto; background:white; border-radius:18px; padding:28px; box-shadow:0 10px 25px rgba(0,0,0,0.06);">

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
                <div>
                    <h2 style="font-size:24px; font-weight:bold; margin:0;">Data Matakuliah</h2>
                    <p style="color:#64748b; margin-top:6px;">Kelola data matakuliah</p>
                </div>

                <a href="{{ route('matakuliah.create') }}"
                   style="background:#2563eb; color:white; padding:10px 18px; border-radius:8px; text-decoration:none; font-weight:600;">
                    + Tambah Matakuliah
                </a>
            </div>

            <table style="width:100%; border-collapse:collapse; font-size:15px;">
                <thead>
                    <tr style="background:#f1f5f9; color:#475569;">
                        <th style="padding:14px; text-align:center; width:70px;">No</th>
                        <th style="padding:14px; text-align:left;">Nama Matakuliah</th>
                        <th style="padding:14px; text-align:center; width:100px;">SKS</th>
                        <th style="padding:14px; text-align:left; width:220px;">Jurusan</th>
                        <th style="padding:14px; text-align:center; width:180px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($matakuliahs as $mk)
                    <tr style="border-bottom:1px solid #e5e7eb;">
                        <td style="padding:14px; text-align:center;">{{ $loop->iteration }}</td>
                        <td style="padding:14px; font-weight:600;">{{ $mk->nama_matakuliah }}</td>

                        <td style="padding:14px; text-align:center;">
                            <span style="background:#e0f2fe; color:#0369a1; padding:5px 12px; border-radius:20px;">
                                {{ $mk->sks }}
                            </span>
                        </td>

                        <td style="padding:14px;">
                            {{ $mk->jurusan->nama_jurusan ?? '-' }}
                        </td>

                        <td style="padding:14px; text-align:center; white-space:nowrap;">
                            <a href="{{ route('matakuliah.edit', $mk->id_matakuliah) }}"
                               style="border:1px solid #2563eb; color:#2563eb; padding:6px 12px; border-radius:6px; text-decoration:none; margin-right:6px;">
                                Edit
                            </a>

                            <form action="{{ route('matakuliah.destroy', $mk->id_matakuliah) }}" method="POST" style="display:inline;">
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