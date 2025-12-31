<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Track;
use App\Models\SoundEffect;
use App\Models\SoundLicense;

class CartController extends Controller
{
    // Tampilkan Halaman Keranjang
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    // Tambah Item ke Keranjang
    public function addToCart(Request $request)
    {
        $request->validate([
            'item_id'    => 'required',
            'item_type'  => 'required|in:track,sfx',
            'license_id' => 'required|exists:sound_licenses,id',
        ]);

        $license = SoundLicense::findOrFail($request->license_id);
        
        // Cek Tipe Item & Ambil Data
        if ($request->item_type === 'track') {
            $item = Track::findOrFail($request->item_id);
            $title = $item->title;
            $artist = $item->artist;
            $cover = $item->cover_url; 
        } else {
            $item = SoundEffect::findOrFail($request->item_id);
            $title = $item->title;
            $artist = 'Sound Effect'; 
            $cover = asset('assets/compiled/svg/sound-wave.svg'); 
        }

        $cart = session()->get('cart', []);
        
        // ID Unik Cart: tipe-id_item-id_lisensi
        $cartItemId = "{$request->item_type}-{$item->id}-{$license->id}";

        if(isset($cart[$cartItemId])) {
            return back()->with('error', 'Item ini sudah ada di keranjang.');
        }

        // Simpan ke Session
        $cart[$cartItemId] = [
            'item_id'      => $item->id,
            'item_type'    => $request->item_type,
            'title'        => $title,
            'artist'       => $artist,
            'cover_url'    => $cover,
            'license_id'   => $license->id,
            'license_name' => $license->name,
            'price'        => $license->price,
        ];

        session()->put('cart', $cart);
        
        return back()->with('success', 'Berhasil masuk keranjang!');
    }

    // Hapus Item dari Keranjang
    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            return back()->with('success', 'Item dihapus.');
        }
    }
}