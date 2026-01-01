<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    /**
     * Display gallery for ustadz
     */
    public function ustadzIndex()
    {
        $ustadz = Auth::user()->ustadz;
        
        if (!$ustadz) {
            return redirect()->route('ustadz.profile')
                ->with('warning', 'Silakan lengkapi profil ustadz terlebih dahulu.');
        }

        $galleries = Gallery::where('ustadz_id', $ustadz->id)
            ->latest()
            ->paginate(12);

        return view('ustadz.gallery.index', compact('galleries'));
    }

    /**
     * Display gallery for masjid
     */
    public function masjidIndex()
    {
        $masjid = Auth::user()->masjid;
        
        if (!$masjid) {
            return redirect()->route('masjid.profile')
                ->with('warning', 'Silakan lengkapi profil masjid terlebih dahulu.');
        }

        $galleries = Gallery::where('masjid_id', $masjid->id)
            ->latest()
            ->paginate(12);

        return view('masjid.gallery.index', compact('galleries'));
    }

    /**
     * Store a newly created gallery item
     */
    public function store(\App\Http\Requests\StoreGalleryRequest $request)
    {
        $validated = $request->validated();

        if ($validated['type'] === 'ustadz') {
            $ustadz = Auth::user()->ustadz;
            if (!$ustadz) {
                return redirect()->route('ustadz.profile')
                    ->with('warning', 'Silakan lengkapi profil ustadz terlebih dahulu.');
            }

            $validated['gambar'] = $request->file('gambar')->store('galleries/ustadz', 'public');
            $validated['ustadz_id'] = $ustadz->id;
            unset($validated['type']);

            Gallery::create($validated);

            return redirect()->route('ustadz.gallery.index')
                ->with('success', 'Foto berhasil ditambahkan ke galeri.');
        } else {
            $masjid = Auth::user()->masjid;
            if (!$masjid) {
                return redirect()->route('masjid.profile')
                    ->with('warning', 'Silakan lengkapi profil masjid terlebih dahulu.');
            }

            $validated['gambar'] = $request->file('gambar')->store('galleries/masjid', 'public');
            $validated['masjid_id'] = $masjid->id;
            unset($validated['type']);

            Gallery::create($validated);

            return redirect()->route('masjid.gallery.index')
                ->with('success', 'Foto berhasil ditambahkan ke galeri.');
        }
    }

    /**
     * Remove the specified gallery item
     */
    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);

        // Check ownership
        if ($gallery->ustadz_id) {
            if ($gallery->ustadz_id !== Auth::user()->ustadz->id) {
                abort(403);
            }
        } elseif ($gallery->masjid_id) {
            if ($gallery->masjid_id !== Auth::user()->masjid->id) {
                abort(403);
            }
        } else {
            abort(403);
        }

        // Delete image file
        if ($gallery->gambar && Storage::disk('public')->exists($gallery->gambar)) {
            Storage::disk('public')->delete($gallery->gambar);
        }

        $gallery->delete();

        return back()->with('success', 'Foto berhasil dihapus dari galeri.');
    }
}
