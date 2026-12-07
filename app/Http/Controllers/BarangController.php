<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Satuan;
use App\Models\Produk;
use App\Models\ProdukVarian;
use App\Models\ProdukFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\StokBarang;
use App\Models\StokMovement;
use App\Models\HppRiwayat;
use App\Models\HppRiwayatDetail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Milon\Barcode\DNS1D;
use Milon\Barcode\DNS2D;

class BarangController extends Controller
{
    // public function index()
    // {
    //     $barang = Barang::with('satuan', 'stok')->get();
    //     return view('pages.master.barang.index', compact('barang'));
    // }
    public function index(Request $request)
    {
        $query = Barang::with('satuan', 'stok');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        // Sort
        $sortColumn = $request->get('sort', 'nama_barang');
        $sortDir    = $request->get('direction', 'asc');
        $allowed    = ['sku', 'nama_barang', 'harga_1', 'harga_2', 'keterangan'];

        if (in_array($sortColumn, $allowed)) {
            $query->orderBy($sortColumn, $sortDir);
        }

        $perPage = in_array($request->get('per_page'), [10, 25, 50, 100])
            ? $request->get('per_page')
            : 10;

        $barang = $query->paginate($perPage)->withQueryString();

        return view('pages.master.barang.index', compact('barang'));
    }

    public function create()
    {
        $satuan = Satuan::all();
        return view('pages.master.barang.create', compact('satuan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sku'           => 'required|string|unique:barang,sku',
            'nama_barang'   => 'required|string',
            'kategori'   => 'nullable|string',
            'satuan_id'     => 'required|exists:satuan,id',
            'harga_1'       => 'required|numeric|min:0',
            'harga_2'       => 'nullable|numeric|min:0',
            'stok_minimum'  => 'nullable|integer|min:0',
            'stok_awal'     => 'required|integer|min:0',
            'keterangan'    => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {

            // 1. Simpan barang
            $barang = Barang::create([
                'sku'          => $request->sku,
                'nama_barang'  => $request->nama_barang,
                'kategori'  => $request->kategori,
                'satuan_id'    => $request->satuan_id,
                'harga_1'      => $request->harga_1,
                'harga_2'      => $request->harga_2,
                'stok_minimum' => $request->stok_minimum ?? 0,
                'keterangan'   => $request->keterangan,
            ]);

            // 2. Simpan stok awal
            StokBarang::create([
                'barang_id' => $barang->id,
                'jumlah_stok' => $request->stok_awal
            ]);

            // 3. Catat movement stok
            StokMovement::create([
                'barang_id'      => $barang->id,
                'jenis'          => 'masuk',
                'qty'            => $request->stok_awal,
                'stok_sebelum'   => 0,
                'stok_sesudah'   => $request->stok_awal,
                'referensi_tipe' => 'stok_awal',
                'referensi_id'   => $barang->id,
                'keterangan'     => 'Input stok awal saat membuat barang',
                'created_by'     => Auth::guard('pengguna')->user()->id
            ]);

            // 4. Catat riwayat HPP awal
            HppRiwayat::create([
                'barang_id'  => $barang->id,
                'hpp_lama'   => 0,
                'hpp_baru'   => $request->harga_1,
                'tanggal'    => now(),
                'created_by' => Auth::guard('pengguna')->user()->id,
            ]);

            DB::commit();

            return redirect()->route('barang.index')
                ->with('success', 'Barang dan stok awal berhasil ditambahkan.');
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menyimpan data.');
        }
    }

    public function show(string $id)
    {
        $barang = Barang::with('satuan', 'stok', 'stokMovement')->findOrFail($id);
        return view('pages.master.barang.show', compact('barang'));
    }

    public function edit(string $id)
    {
        $barang = Barang::findOrFail($id);
        $stok = StokBarang::where('barang_id', $id)->first();
        $satuan = Satuan::all();
        return view('pages.master.barang.edit', compact('barang', 'satuan', 'stok'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'sku'          => 'required|string|max:50|unique:barang,sku,' . $id,
            'nama_barang'  => 'required|string|max:100',
            'satuan_id'    => 'required|exists:satuan,id',
            'harga_1'      => 'required|numeric|min:0',
            'harga_2'      => 'nullable|numeric|min:0',
            'stok_minimum' => 'nullable|integer|min:0',
            'kategori'   => 'nullable|string',
            'keterangan'   => 'nullable|string',
        ]);

        $data = $request->all();

        $barang = Barang::findOrFail($id);

        $hppLama = (float) $barang->harga_1;

        $barang->update([
            'sku'          => $data['sku'],
            'nama_barang'  => $data['nama_barang'],
            'kategori'  => $data['kategori'],
            'satuan_id'    => $data['satuan_id'],
            'harga_1'      => $data['harga_1'],
            'harga_2'      => $data['harga_2'] ?? null,
            'stok_minimum' => $data['stok_minimum'] ?? 0,
            'keterangan'   => $data['keterangan'] ?? null,
        ]);

        // Catat riwayat HPP jika nilai harga HPP berubah
        $hppBaru = (float) $data['harga_1'];
        if ($hppBaru != $hppLama) {
            HppRiwayat::create([
                'barang_id'  => $barang->id,
                'hpp_lama'   => $hppLama,
                'hpp_baru'   => $hppBaru,
                'tanggal'    => now(),
                'created_by' => Auth::guard('pengguna')->user()->id,
            ]);
        }

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui.');
    }



    public function destroy(string $id)
    {
        DB::beginTransaction();

        try {

            $barang = Barang::findOrFail($id);

            if ($barang->pembelianDetail->count() > 0) {
                throw new \Exception("Barang tidak bisa dihapus karena masih digunakan di data pembelian !");
            }

            if ($barang->penjualanDetail->count() > 0) {
                throw new \Exception("Barang tidak bisa dihapus karena masih digunakan di data penjualan !");
            }

            // hapus histori stok
            StokMovement::where('barang_id', $barang->id)->delete();

            // hapus stok saat ini
            StokBarang::where('barang_id', $barang->id)->delete();

            // hapus barang
            $barang->delete();

            DB::commit();

            return redirect()
                ->route('barang.index')
                ->with('success', 'Barang berhasil dihapus.');
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()
                ->route('barang.index')
                ->with('error', $e->getMessage());
        }
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return response()->json(['success' => false, 'message' => 'Tidak ada data yang dipilih.']);
        }

        DB::beginTransaction();

        try {
            $errors = [];

            foreach ($ids as $id) {
                $barang = Barang::find($id);
                if (!$barang) continue;

                if ($barang->pembelianDetail->count() > 0) {
                    $errors[] = "SKU {$barang->sku} digunakan di data pembelian.";
                    continue;
                }

                if ($barang->penjualanDetail->count() > 0) {
                    $errors[] = "SKU {$barang->sku} digunakan di data penjualan.";
                    continue;
                }

                StokMovement::where('barang_id', $barang->id)->delete();
                StokBarang::where('barang_id', $barang->id)->delete();
                $barang->delete();
            }

            DB::commit();

            if (!empty($errors)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sebagian barang tidak bisa dihapus: ' . implode(', ', $errors)
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => count($ids) . ' barang berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function apiIndex()
    {
        $barang = Barang::with(['satuan', 'stok'])->paginate(50);
        return response()->json([
            'message'      => 'success get barang',
            'total_barang' => $barang->total(),
            'data'         => $barang->items(),
        ]);
    }

    public function search(Request $req)
    {

        $q = $req->q;

        return Barang::where('nama_barang', 'like', "%$q%")
            ->orWhere('sku', 'like', "%$q%")
            ->limit(50)
            ->with('stok')
            ->get();
    }

    public function searchByWord(Request $req)
    {
        $nama = $req->nama;
        $words = explode(' ', $nama);
        $w1 = $words[0] ?? '';
        $w2 = $words[1] ?? '';

        $query = Barang::query();
        if ($w1 || $w2) {
            $query->where(function ($q) use ($w1, $w2) {
                $has = false;
                if ($w1) {
                    $q->where('nama_barang', 'like', "$w1%");
                    $has = true;
                }
                if ($w2) {
                    if ($has) {
                        $q->orWhere('nama_barang', 'like', "$w2%");
                    } else {
                        $q->where('nama_barang', 'like', "$w2%");
                    }
                }
            });
        }

        $query->where(function ($q) use ($req) {
            $q->whereNull('produk_id');
            if ($req->filled('produk_id')) {
                $q->orWhere('produk_id', $req->produk_id);
            }
        });

        return $query->limit(50)->with('stok')->get();
    }

    public function searchGrouped(Request $req)
    {
        $q = $req->q;

        $query = Barang::query()->with('stok');

        if ($q) {
            $query->where(function ($qq) use ($q) {
                $qq->where('nama_barang', 'like', "%$q%")
                    ->orWhere('sku', 'like', "%$q%");
            });
        }

        $query->where(function ($qq) use ($req) {
            $qq->whereNull('produk_id');
            if ($req->filled('produk_id')) {
                $qq->orWhere('produk_id', $req->produk_id);
            }
        });

        $barang = $query->get();

        $groups = [];
        foreach ($barang as $item) {
            $words = explode(' ', $item->nama_barang);
            $key = strtolower($words[0] ?? '');
            if ($key === '') continue;

            if (!isset($groups[$key])) {
                $groups[$key] = [
                    'first_item' => $item,
                    'count' => 1,
                ];
            } else {
                $groups[$key]['count']++;
            }
        }

        $result = [];
        foreach ($groups as $group) {
            $item = $group['first_item'];
            $words = explode(' ', $item->nama_barang);
            $prefix = $words[0];
            if (isset($words[1])) {
                $prefix .= ' ' . $words[1];
            }

            $result[] = [
                'id' => $item->id,
                'nama_barang' => $prefix . ' (' . $group['count'] . ' varian)',
                'harga_2' => $item->harga_2,
                'stok' => $item->stok,
            ];
        }

        return response()->json($result);
    }

    public function barcode($sku)
    {

        return Barang::where('sku', $sku)->with('stok')->first();
    }

    public function downloadBarcode($id)
    {
        $barang = Barang::findOrFail($id);
        $sku    = $barang->sku;

        // 1. Generate QR code PNG (raw binary)
        $barcode    = new DNS2D();
        $barcodePng = base64_decode($barcode->getBarcodePNG($sku, 'QRCODE', 10, 10));

        // 2. Load ke GD
        $barcodeImg = imagecreatefromstring($barcodePng);
        $bcWidth    = imagesx($barcodeImg);
        $bcHeight   = imagesy($barcodeImg);

        // 3. Canvas dengan ruang teks di bawah
        $textHeight = 24;
        $padding    = 8;
        $canvas     = imagecreatetruecolor($bcWidth, $bcHeight + $textHeight + $padding);

        // 4. Background putih
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);

        // 5. Copy QR ke canvas
        imagecopy($canvas, $barcodeImg, 0, 0, 0, 0, $bcWidth, $bcHeight);

        // 6. Tulis teks SKU di tengah bawah
        $black     = imagecolorallocate($canvas, 0, 0, 0);
        $fontSize  = 4;
        $textWidth = imagefontwidth($fontSize) * strlen($sku);
        $textX     = (int)(($bcWidth - $textWidth) / 2);
        $textY     = $bcHeight + $padding;
        imagestring($canvas, $fontSize, $textX, $textY, $sku, $black);

        // 7. Output PNG download
        header('Content-Type: image/png');
        header('Content-Disposition: attachment; filename="qrcode-' . $sku . '.png"');

        imagepng($canvas);

        imagedestroy($canvas);
        imagedestroy($barcodeImg);
        exit;
    }

    public function bulkUpdateHpp(Request $request)
    {
        $request->validate([
            'ids'       => 'required|array|min:1',
            'ids.*'     => 'exists:barang,id',
            'harga_hpp' => 'required|numeric|min:0',
            'details'   => 'nullable|array',
            'details.*.nama_biaya' => 'nullable|string|max:255',
            'details.*.harga'      => 'nullable|numeric|min:0',
        ]);

        $hppBaru = (float) $request->harga_hpp;
        $userId  = Auth::guard('pengguna')->user()->id;

        // Detail biaya yang valid (nama terisi)
        $details = collect($request->details ?? [])
            ->filter(fn($d) => isset($d['nama_biaya']) && trim($d['nama_biaya']) !== '')
            ->map(function ($d) {
                return [
                    'nama_biaya' => trim($d['nama_biaya']),
                    'harga'      => (float) ($d['harga'] ?? 0),
                ];
            })
            ->values()
            ->all();

        DB::beginTransaction();
        try {
            $barangList = Barang::whereIn('id', $request->ids)->get();

            foreach ($barangList as $barang) {
                $hppLama = (float) $barang->harga_1;

                $barang->update(['harga_1' => $hppBaru]);

                // Catat riwayat HPP per barang
                $riwayat = HppRiwayat::create([
                    'barang_id'  => $barang->id,
                    'hpp_lama'   => $hppLama,
                    'hpp_baru'   => $hppBaru,
                    'tanggal'    => now(),
                    'created_by' => $userId,
                ]);

                // Catat detail biaya pembentuk HPP
                foreach ($details as $detail) {
                    HppRiwayatDetail::create([
                        'hpp_riwayat_id' => $riwayat->id,
                        'nama_biaya'     => $detail['nama_biaya'],
                        'harga'          => $detail['harga'],
                        'tanggal'        => now(),
                        'created_by'     => $userId,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => count($barangList) . ' barang berhasil diupdate harga HPP-nya.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Ambil detail biaya HPP dari riwayat terbaru untuk prefill modal.
     * Hanya dikembalikan bila seluruh barang terpilih memiliki riwayat
     * terbaru yang identik (hpp_lama, hpp_baru, dan komposisi detail biaya).
     * Urutan detail biaya diabaikan saat perbandingan.
     */
    public function hppPrefill(Request $request)
    {
        $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'exists:barang,id',
        ]);

        $ids = array_values(array_unique(array_map('intval', $request->ids)));

        // Harga HPP saat ini (sebelum disimpan) untuk info di modal
        $barangHarga   = Barang::whereIn('id', $ids)->pluck('harga_1', 'id')
            ->map(fn($v) => (float) $v);
        $hppInfo = [
            'current_hpp_min' => $barangHarga->min(),
            'current_hpp_max' => $barangHarga->max(),
        ];

        // Riwayat terbaru per barang (tanggal desc, lalu id desc)
        $latest = HppRiwayat::with(['detail' => fn($q) => $q->orderBy('id')])
            ->whereIn('barang_id', $ids)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get()
            ->groupBy('barang_id')
            ->map(fn($rows) => $rows->first());

        // Semua barang harus punya riwayat HPP terbaru
        if ($latest->count() !== count($ids)) {
            return response()->json(array_merge(['prefill' => false], $hppInfo));
        }

        $firstBarangId = $ids[0];
        $firstDetails  = [];
        $signatures    = [];

        foreach ($ids as $id) {
            $riwayat = $latest->get($id);
            if (!$riwayat) {
                return response()->json(array_merge(['prefill' => false], $hppInfo));
            }

            $detailRows = $riwayat->detail->map(fn($d) => [
                'nama_biaya' => trim((string) $d->nama_biaya),
                'harga'      => (float) $d->harga,
            ])->values()->all();

            if ($id === $firstBarangId) {
                $firstDetails = $detailRows;
            }

            // Signature order-independent: bandingkan komposisi biaya yang di-sort
            $tokens = collect($detailRows)
                ->map(fn($d) => $d['nama_biaya'] . ':' . number_format($d['harga'], 2, '.', ''))
                ->sort()
                ->values()
                ->implode(';');

            // hpp_lama diabaikan (nilai historis, tidak dipakai di form).
            // Yang dibandingkan: hpp_baru + komposisi detail (urutan diabaikan).
            $signatures[$id] = number_format((float) $riwayat->hpp_baru, 2, '.', '')
                . '|' . $tokens;
        }

        if (count(array_unique(array_values($signatures))) !== 1) {
            return response()->json(array_merge(['prefill' => false], $hppInfo));
        }

        $first = $latest->get($firstBarangId);

        return response()->json(array_merge([
            'prefill'  => true,
            'hpp_lama' => (float) $first->hpp_lama,
            'hpp_baru' => (float) $first->hpp_baru,
            'details'  => $firstDetails,
        ], $hppInfo));
    }

    public function bulkUpdateHargaReseller(Request $request)
    {
        $request->validate([
            'ids'            => 'required|array|min:1',
            'ids.*'          => 'exists:barang,id',
            'harga_reseller' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            Barang::whereIn('id', $request->ids)
                ->update(['harga_2' => $request->harga_reseller]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => count($request->ids) . ' barang berhasil diupdate harga reseller-nya.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function bulkUpdateStokMinimum(Request $request)
    {
        $request->validate([
            'ids'          => 'required|array|min:1',
            'ids.*'        => 'exists:barang,id',
            'stok_minimum' => 'required|integer|min:0',
        ]);

        DB::beginTransaction();
        try {
            Barang::whereIn('id', $request->ids)
                ->update(['stok_minimum' => $request->stok_minimum]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => count($request->ids) . ' barang berhasil diupdate stok minimum-nya menjadi ' . $request->stok_minimum . '.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function bulkKelompokanProduk(Request $request)
    {
        $request->validate([
            'ids'         => 'required|array|min:1',
            'ids.*'       => 'exists:barang,id',
            'nama_produk' => 'required|string|max:255',
            'slug'        => 'required|string|max:255|unique:produk,slug',
            'deskripsi'   => 'nullable|string',
            'harga_normal'=> 'required|numeric|min:0',
            'status'      => 'required|in:aktif,nonaktif',
            'berat_gram'  => 'nullable|integer|min:0',
            'panjang_cm'  => 'nullable|integer|min:0',
            'lebar_cm'    => 'nullable|integer|min:0',
            'tinggi_cm'   => 'nullable|integer|min:0',
            'foto.*'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $alreadyGrouped = Barang::whereIn('id', $request->ids)->whereNotNull('produk_id')->get();
        if ($alreadyGrouped->isNotEmpty()) {
            $names = $alreadyGrouped->pluck('nama_barang')->take(5)->implode(', ');
            return response()->json([
                'success' => false,
                'message' => 'Barang berikut sudah memiliki produk: ' . $names . '. Hapus kelompok produk sebelumnya jika ingin menggrup ulang.',
            ]);
        }

        DB::beginTransaction();
        try {
            $produk = Produk::create([
                'nama_produk'  => $request->nama_produk,
                'slug'         => $request->slug,
                'deskripsi'    => $request->deskripsi,
                'harga_normal' => $request->harga_normal,
                'status'       => $request->status,
                'berat_gram'   => $request->berat_gram,
                'panjang_cm'   => $request->panjang_cm,
                'lebar_cm'     => $request->lebar_cm,
                'tinggi_cm'    => $request->tinggi_cm,
            ]);

            $barangs = Barang::whereIn('id', $request->ids)->get();

            foreach ($barangs as $barang) {
                $barang->update(['produk_id' => $produk->id]);

                $words = explode(' ', $barang->nama_barang);

                $size = null;
                for ($i = 2; $i <= 3; $i++) {
                    if (isset($words[$i]) && preg_match('/\d/', $words[$i])) {
                        $size = $words[$i];
                        break;
                    }
                }

                ProdukVarian::create([
                    'produk_id' => $produk->id,
                    'barang_id' => $barang->id,
                    'warna'     => $words[1] ?? null,
                    'size'      => $size,
                ]);
            }

            if ($request->hasFile('foto')) {
                foreach ($request->file('foto') as $i => $file) {
                    $path = $file->store('produk/foto', 'public');
                    ProdukFoto::create([
                        'produk_id' => $produk->id,
                        'foto'      => $path,
                        'urutan'    => $i + 1,
                        'is_utama'  => $i === 0,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Produk "' . $produk->nama_produk . '" berhasil dibuat dengan ' . count($barangs) . ' varian.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
