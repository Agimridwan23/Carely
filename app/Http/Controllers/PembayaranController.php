<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donatur;
use App\Models\Donasi;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        // Ambil campaign_id dari URL
        $campaignId = $request->query('campaign_id');

        // Validasi: campaign_id harus ada
        if (!$campaignId) {
            return redirect('/')->with('error', 'Pilih campaign terlebih dahulu!');
        }

        // Ambil data campaign
        $campaign = Campaign::find($campaignId);

        // Validasi: campaign harus ada
        if (!$campaign) {
            return redirect('/')->with('error', 'Campaign tidak ditemukan!');
        }

        // PERBAIKAN: Pakai view 'donaturs.create' bukan 'pembayaran'
        return view('donaturs.create', compact('campaign'));
    }

    public function proses(Request $request)
    {
        // Validasi input
        $request->validate([
            'campaign_id' => 'required|exists:campaigns,id',
            'nama' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:10000',
            'metode_bayar' => 'required|string',
            'pesan' => 'nullable|string',
            'bukti_bayar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // 1. Simpan/Update Donatur
        $donatur = Donatur::firstOrCreate(
            ['nama' => $request->nama],
            [
                'pesan' => $request->pesan,
                'total_donasi' => 0,
                'tipe_bayar' => $request->metode_bayar
            ]
        );

        // Update total donasi donatur
        $donatur->total_donasi += $request->jumlah;
        $donatur->save();

        // 2. Upload bukti bayar (jika ada)
        $buktiBayar = null;
        if ($request->hasFile('bukti_bayar')) {
            $file = $request->file('bukti_bayar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/bukti_bayar'), $filename);
            $buktiBayar = $filename;
        }

        // 3. Simpan data donasi
        Donasi::create([
            'campaign_id' => $request->campaign_id,
            'donatur_id' => $donatur->id,
            'jumlah' => $request->jumlah,
            'metode_bayar' => $request->metode_bayar,
            'status' => 'pending', // Admin akan verifikasi nanti
            'bukti_bayar' => $buktiBayar
        ]);

    return redirect('/donasi')->with('success', 'Terima kasih! Donasi Anda Kami Terima.');
    }
}
