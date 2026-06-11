<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::with('jurusan')->get();
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        $jurusans = Jurusan::all();
        return view('mahasiswa.create', compact('jurusans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required',
            'nama' => 'required',
            'id_jurusan' => 'required'
        ]);

        Mahasiswa::create($request->all());
        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambahkan');
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $jurusans = Jurusan::all();
        return view('mahasiswa.edit', compact('mahasiswa', 'jurusans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nim' => 'required',
            'nama' => 'required',
            'id_jurusan' => 'required'
        ]);

        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->update($request->all());

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diupdate');
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil dihapus');
    }
}

// PRINT CSV
public function exportCsv()
{
    $fileName = 'mahasiswa.sv';

    $headers = [
        'Content-Type' => 'text/csv; charset=UTF-8',
        'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
    ];

    $callback = function () {

        $file = fopen('php://output', 'w');

        // BOM UTF-8 agar terbaca di Excel
        fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Header kolom
        fputcsv($file, [
            'ID',
            'NIM',
            'Nama',
            'Jurusan'
        ], ';');

        $mahasiswa = Mahasiswa::with('detail_jurusan')->get();

        foreach ($mahasiswa as $item) {

            fputcsv($file, [
                $item->id,
                $item->nim,
                $item->nama,
                $item->detail_jurusan->nama_jurusan ?? '-',
            ], ';');
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}


// PRINT PDF
public function print()
{
    $mahasiswa = Mahasiswa::with('detail_jurusan')->get();

    return view('mahasiswa.print', compact('mahasiswa'));
}


// PRINT EXCEL
public function exportExcel()
{
    $mahasiswa = Mahasiswa::with('detail_jurusan')->get();

    return response()
        ->view('mahasiswa.excel', compact('mahasiswa'))
        ->header('Content-Type', 'application/vnd.ms-excel')
        ->header('Content-Disposition', 'attachment; filename="mahasiswa.xls"');
}

