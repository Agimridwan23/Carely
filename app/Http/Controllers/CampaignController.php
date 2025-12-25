<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::latest()->get();
        return view('campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        return view('campaigns.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'target_donasi' => 'required|numeric|min:1',
            'thumbnail' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $filename = null;

        if ($request->hasFile('thumbnail')) {
            $filename = time() . '.' . $request->thumbnail->extension();
            $request->thumbnail->move(public_path('images/campaigns'), $filename);
        }

        // === Generate slug unik ===
        $slug = Str::slug($request->judul);
        $count = Campaign::where('slug', 'LIKE', "{$slug}%")->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        Campaign::create([
            'judul'         => $request->judul,
            'slug'          => $slug,
            'deskripsi'     => $request->deskripsi,
            'target_donasi' => $request->target_donasi,
            'thumbnail'     => $filename,
        ]);

        return redirect()->route('campaigns.index')->with('success', 'Campaign berhasil ditambahkan!');
    }

    public function donasi()
{
    $campaigns = Campaign::latest()->get();

    // Jika kamu punya total donatur & total terkumpul
    // sesuaikan saja dengan tabel yang kamu gunakan.
    $totalTerkumpul = 0;
    $totalOrang = 0;

    return view('donasi', compact('campaigns', 'totalTerkumpul', 'totalOrang'));
}


    public function edit($id)
    {
        $campaign = Campaign::findOrFail($id);
        return view('campaigns.edit', compact('campaign'));
    }

    public function update(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'target_donasi' => 'required|numeric|min:1',
            'thumbnail' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $filename = $campaign->thumbnail;

        if ($request->hasFile('thumbnail')) {
            $filename = time() . '.' . $request->thumbnail->extension();
            $request->thumbnail->move(public_path('images/campaigns'), $filename);
        }

        // === Update slug jika judul berubah ===
        if ($request->judul !== $campaign->judul) {
            $slug = Str::slug($request->judul);
            $count = Campaign::where('slug', 'LIKE', "{$slug}%")->where('id', '!=', $campaign->id)->count();
            if ($count > 0) {
                $slug .= '-' . ($count + 1);
            }
        } else {
            $slug = $campaign->slug; // tetap pakai slug lama
        }

        $campaign->update([
            'judul'         => $request->judul,
            'slug'          => $slug,
            'deskripsi'     => $request->deskripsi,
            'target_donasi' => $request->target_donasi,
            'thumbnail'     => $filename,
        ]);

        return redirect()->route('campaigns.index')->with('success', 'Campaign berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $campaign = Campaign::findOrFail($id);
        $campaign->delete();

        return redirect()->route('campaigns.index')->with('success', 'Campaign berhasil dihapus!');
    }
}
