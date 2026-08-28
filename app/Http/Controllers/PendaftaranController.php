<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index()
    {
        return view('pendaftaran.index'); // form pendaftaran
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'telepon' => 'required|string|max:20',
            'lomba' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        Pendaftaran::create([
            'nama' => $request->input('nama'),
            'email' => $request->input('email'),
            'telepon' => $request->input('telepon'),
            'lomba' => $request->input('lomba'),
            'catatan' => $request->input('catatan'),
            'status' => 'menunggu',
            'pesan_admin' => 'Pendaftaran kamu sedang diperiksa oleh panitia.',
        ]);

        return redirect()->route('landing')->with('success', 'Pendaftaran berhasil dikirim!');
    }

    public function cek_status(Request $request)
    {

        //validaasi cek_status

        $request->validate([
            'identifier' => 'required|string|max:255',
        ]);


        //ambil data dari form input cek_status

        $identifier = $request->input('identifier');

        $pendaftaran = Pendaftaran::where('email', $identifier)
            ->orWhere('telepon', $identifier)
            ->first();

        if ($pendaftaran) {
            return view('landing', [
                'pendaftaran' => $pendaftaran,
                'success' => 'Data pendaftaran berhasil ditemukan!'
                ]);
        } else {
            return view('landing', ['error' => 'Data pendaftaran gagal ditemukan!']);
        }
    }

    //admin index
    public function adminIndex()
    {
        $pendaftarans = Pendaftaran::all();
        return view('admin.pendaftaran.index', [
            'pendaftarans' => $pendaftarans
        ]);
    }

    Public function updateStatus(Request $request, $id)
    {
            //validasi status
            $request->validate([
            'status' => 'in:menunggu,diverifikasi,ditolak'
        ]);

        //cari pendaftar berdasarkan id
        $pendaftaran = Pendaftaran::find($id);

        //ambil status baru
        $status = $request->input('status');

        $pesan = match($status) {
            'menunggu' => 'pendaftaran kamu sedang diperiksa oleh panitia.',
            'diverifikasi' => 'pendaftaran kamu telah diverifikasi oleh panitia.',
            'ditolak' => "pendaftaran kamu ditolak oleh panitia.",
        };

        //ubah $pendaftaran->status
        $pendaftaran->status = $status;
        $pendaftaran->pesan_admin = $pesan;

        //save
        $pendaftaran->save();

        //redirect
        return redirect()->route('admin.pendaftaran.index')->with('success', 'Status Berhasil Diperbarui!');

    }
}
