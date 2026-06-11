<x-app-layout>
    <div style="background:#f4f7ff; min-height:100vh; padding:40px; color:#111827;">
        <div style="max-width:700px; margin:0 auto; background:white; border-radius:18px; padding:28px; box-shadow:0 10px 25px rgba(0,0,0,0.06);">

            <h2 style="font-size:24px; font-weight:bold;">Editpp Matakuliah</h2>
            <p style="color:#64748b; margin-bottom:25px;">Isi data matakuliah</p>

            <form action="{{ route('matakuliah.store') }}" method="POST">
                @csrf

                <div style="margin-bottom:18px;">
                    <label style="font-weight:600;">Nama Matakuliah</label>
                    <input type="text" name="nama_matakuliah"
                           style="width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:10px;">
                </div>

                <div style="margin-bottom:18px;">
                    <label style="font-weight:600;">SKS</label>
                    <input type="number" name="sks"
                           style="width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:10px;">
                </div>

                <div style="margin-bottom:24px;">
                    <label style="font-weight:600;">Jurusan</label>
                    <select name="id_jurusan"
                            style="width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:10px;">
                        @foreach($jurusans as $j)
                            <option value="{{ $j->id_jurusan }}">{{ $j->nama_jurusan }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="display:flex; gap:10px;">
                    <button style="background:#2563eb; color:white; padding:10px 18px; border-radius:8px;">
                        Simpan
                    </button>

                    <a href="{{ route('matakuliah.index') }}"
                       style="background:#e5e7eb; color:#111827; padding:10px 18px; border-radius:8px; text-decoration:none;">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>
</x-app-layout>