<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function create(): View
    {
        $ims = DB::connection('ims');

        $packages = Package::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($pkg) {
                $cat = strtolower(trim((string) ($pkg->category ?? '')));
                $isBisnis = in_array($cat, ['soho', 'bisnis'], true)
                    || in_array(strtoupper(trim($pkg->name)), ['UMKM BASIC', 'UMKM PLUS', 'BISNIS PRO', 'BISNIS ENTERPRISE'], true);

                return [
                    'id' => $pkg->id,
                    'name' => $pkg->name,
                    'category_key' => $isBisnis ? 'bisnis' : 'broadband',
                    'category_label' => $isBisnis ? 'Paket Bisnis' : 'Paket Rumahan',
                    'speed' => $pkg->speed,
                    'price' => (int) $pkg->price,
                ];
            })
            ->values();

        $layananList = collect([
            (object) ['kode_kategori_bandwith' => 'broadband', 'nama_kategori_bandwith' => 'Paket Rumahan'],
            (object) ['kode_kategori_bandwith' => 'bisnis', 'nama_kategori_bandwith' => 'Paket Bisnis'],
        ]);

        $bangunanList = Schema::connection('ims')->hasTable('m_jns_bangunan')
            ? $ims->table('m_jns_bangunan')->where('hide', '0')->orderBy('jenis_bangunan')->get()
            : collect();

        $provinces = Schema::connection('ims')->hasTable('m_wilayah')
            ? $ims->table('m_wilayah')
                ->select('kode_wilayah_provinsi', 'nama_provinsi')
                ->distinct()
                ->orderBy('nama_provinsi')
                ->get()
            : collect();

        return view('daftar', [
            'layananList' => $layananList,
            'paketList' => $packages,
            'bangunanList' => $bangunanList,
            'provinces' => $provinces,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nik_penduduk' => ['required', 'digits:16'],
            'nama_pelanggan' => ['required', 'string', 'max:150'],
            'jenis_kelamin' => ['required', 'in:1,2'],
            'tanggal_lahir' => ['nullable', 'date'],
            'email' => ['nullable', 'email', 'max:150'],
            'nomor_hp' => ['required', 'string', 'max:25'],
            'nomor_hp_2' => ['nullable', 'string', 'max:25'],
            'is_corporate' => ['nullable', 'boolean'],
            'pic' => ['nullable', 'string', 'max:150'],
            'kode_wilayah_kelurahan_ktp' => ['nullable', 'string', 'max:30'],
            'rt_ktp' => ['nullable', 'string', 'max:5'],
            'rw_ktp' => ['nullable', 'string', 'max:5'],
            'alamat_ktp' => ['nullable', 'string', 'max:500'],
            'kode_bandwith' => ['required', 'string', 'max:50'],
            'jenis_bangunan' => ['required', 'string', 'max:50'],
            'nomor_bangunan' => ['nullable', 'string', 'max:30'],
            'kode_wilayah_kelurahan_pasang' => ['required', 'string', 'max:30'],
            'rt_pasang' => ['nullable', 'string', 'max:5'],
            'rw_pasang' => ['nullable', 'string', 'max:5'],
            'alamat_pasang' => ['required', 'string', 'max:500'],
            'lon_lat' => ['nullable', 'string', 'max:100'],
            'loc_maps' => ['nullable', 'string', 'max:500'],
            'note_request' => ['nullable', 'string', 'max:500'],
            'foto_ktp' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'foto_rumah' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ], [
            'nik_penduduk.required' => 'NIK wajib diisi.',
            'nik_penduduk.digits' => 'NIK harus tepat 16 digit angka.',
            'nama_pelanggan.required' => 'Nama lengkap wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'nomor_hp.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'kode_bandwith.required' => 'Paket layanan wajib dipilih.',
            'jenis_bangunan.required' => 'Jenis bangunan wajib dipilih.',
            'kode_wilayah_kelurahan_pasang.required' => 'Kelurahan lokasi pemasangan wajib dipilih.',
            'alamat_pasang.required' => 'Alamat pemasangan wajib diisi.',
        ]);

        $ims = DB::connection('ims');

        $registrationResult = $ims->transaction(function () use ($request, $validated, $ims) {
            $nomorInternet = $this->generateNomorInternet();
            $now = now()->format('Y-m-d H:i:s');
            $currentUser = 'SELF-REG';

            $uploadDir = public_path('uploads/registrasi');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $imsUploadDir = base_path('../ims2/public/uploads/registrasi');
            $fotoKtpName = $this->saveUpload($request, 'foto_ktp', 'ktp', $nomorInternet, $uploadDir, $imsUploadDir);
            $fotoRumahName = $this->saveUpload($request, 'foto_rumah', 'rumah', $nomorInternet, $uploadDir, $imsUploadDir);

            $kelurahanPasang = trim((string) ($validated['kode_wilayah_kelurahan_pasang'] ?? ''));
            if ($kelurahanPasang === '' || !$ims->table('m_wilayah')->where('kode_wilayah_kelurahan', $kelurahanPasang)->exists()) {
                $kelurahanPasang = null;
            }

            $kelurahanKtp = trim((string) ($validated['kode_wilayah_kelurahan_ktp'] ?? ''));
            if ($kelurahanKtp === '' || !$ims->table('m_wilayah')->where('kode_wilayah_kelurahan', $kelurahanKtp)->exists()) {
                $kelurahanKtp = $kelurahanPasang;
            }

            $selectedPackage = Package::find($validated['kode_bandwith']);
            $bandwithKode = trim((string) $validated['kode_bandwith']);
            $bw = null;

            if ($selectedPackage) {
                preg_match('/\d+/', (string) $selectedPackage->speed, $speedMatch);
                $speedMbps = (int) ($speedMatch[0] ?? 0);
                $isBisnis = in_array(strtolower(trim((string) $selectedPackage->category)), ['soho', 'bisnis'], true);
                $targetKategori = $isBisnis ? 'KB1682' : 'KB69771';

                $bw = $ims->table('m_bandwith')
                    ->where('kode_kategori_bandwith', $targetKategori)
                    ->whereRaw('CAST(nominal_bandwith AS UNSIGNED) = ?', [$speedMbps])
                    ->where(function ($q) {
                        $q->where('disable', 0)->orWhereNull('disable');
                    })
                    ->first();

                if (!$bw) {
                    $bw = $ims->table('m_bandwith')
                        ->where('kode_kategori_bandwith', $targetKategori)
                        ->where(function ($q) {
                            $q->where('disable', 0)->orWhereNull('disable');
                        })
                        ->orderByRaw('ABS(CAST(nominal_bandwith AS SIGNED) - ?)', [$speedMbps])
                        ->first();
                }
            } else {
                $bw = $ims->table('m_bandwith')->where('kode_bandwith', $bandwithKode)->first();
            }

            if (!$bw) {
                $bw = $ims->table('m_bandwith')->where('disable', 0)->first();
            }

            $bandwithKode = $bw ? $bw->kode_bandwith : $bandwithKode;

            $paketNotePrefix = $selectedPackage
                ? '[Paket Website: ' . $selectedPackage->name . ' (' . $selectedPackage->speed . ' - Rp ' . number_format((float) $selectedPackage->price, 0, ',', '.') . ')]'
                : null;
            $combinedNote = trim(implode(' ', array_filter([$paketNotePrefix, $validated['note_request'] ?? null])));

            $ims->table('m_pelanggan')->updateOrInsert(
                ['nik_penduduk' => $validated['nik_penduduk']],
                [
                    'nama_penduduk' => $validated['nama_pelanggan'],
                    'jenis_kelamin' => $validated['jenis_kelamin'],
                    'tanggal_lahir' => $validated['tanggal_lahir'] ?: '1990-01-01',
                    'pic' => $request->boolean('is_corporate') ? ($validated['pic'] ?? null) : null,
                    'email' => $validated['email'] ?: '-',
                    'nomor_hp' => $validated['nomor_hp'],
                    'nomor_hp_2' => $validated['nomor_hp_2'] ?: null,
                    'kode_wilayah_kelurahan_ktp' => $kelurahanKtp,
                    'rt_ktp' => str_pad($validated['rt_ktp'] ?: '00', 2, '0', STR_PAD_LEFT),
                    'rw_ktp' => str_pad($validated['rw_ktp'] ?: '00', 2, '0', STR_PAD_LEFT),
                    'alamat_ktp' => $validated['alamat_ktp'] ?: $validated['alamat_pasang'],
                    'user_create' => $currentUser,
                    'date_create' => $now,
                    'date_update' => $now,
                    'user_update' => $currentUser,
                    'hide' => '0',
                ]
            );

            $ontUs = substr($nomorInternet, 0, 10);
            $ontPs = (string) random_int(100000, 999999);

            $ims->table('trx_batchjob_register')->insert([
                'nomor_internet' => $nomorInternet,
                'nik_penduduk' => $validated['nik_penduduk'],
                'nama_pelanggan' => $validated['nama_pelanggan'],
                'rt_pasang' => str_pad($validated['rt_pasang'] ?: '00', 2, '0', STR_PAD_LEFT),
                'rw_pasang' => str_pad($validated['rw_pasang'] ?: '00', 2, '0', STR_PAD_LEFT),
                'nomor_bangunan' => $validated['nomor_bangunan'] ?: '00',
                'alamat_pasang' => $validated['alamat_pasang'],
                'kode_wilayah_kelurahan_pasang' => $kelurahanPasang,
                'jenis_bangunan' => $validated['jenis_bangunan'],
                'lon_lat' => $validated['lon_lat'] ?: null,
                'loc_maps' => $validated['loc_maps'] ?: null,
                'note_request' => $combinedNote !== '' ? $combinedNote : null,
                'kode_bandwith' => $bandwithKode,
                'kode_pop' => null,
                'status_reg' => '11',
                'group_layanan' => 'MEDIANET',
                'nama_sales' => 'MANDIRI / WEBSITE',
                'ont_us' => $ontUs,
                'ont_ps' => $ontPs,
                'last_month_billing' => date('m'),
                'last_year_billing' => date('Y'),
                'islock' => '0',
                'prorate' => '0',
                'hide' => '0',
                'user_create' => $currentUser,
                'date_create' => $now,
                'date_update' => $now,
                'user_update' => $currentUser,
            ]);

            $ims->table('trx_instalasi')->updateOrInsert(
                ['nomor_internet' => $nomorInternet],
                [
                    'kode_instalasi' => 'INS-' . $nomorInternet,
                    'foto_ktp' => $fotoKtpName,
                    'foto_rumah' => $fotoRumahName,
                    'user_create' => $currentUser,
                    'date_create' => $now,
                    'date_update' => $now,
                    'user_update' => $currentUser,
                    'hide' => '0',
                ]
            );

            if (Schema::connection('ims')->hasTable('trx_billing_registrasi')) {
                $biayaReg = (float) ($bw->biaya_reg ?? 500000);
                $ims->table('trx_billing_registrasi')->updateOrInsert(
                    ['nomor_internet' => $nomorInternet],
                    [
                        'kode_billing_registrasi' => 'REG-' . $nomorInternet,
                        'kode_bandwith' => $bandwithKode,
                        'nominal_bandwith' => $bw->nominal_bandwith ?? '0',
                        'potongan' => '0',
                        'desc_potongan' => '-',
                        'ppn' => '0.11',
                        'tax' => '2',
                        'voucher' => '-',
                        'total_reg' => (string) $biayaReg,
                        'notif_mail' => '0',
                        'notif_wa' => '0',
                        'status_bill_reg' => '11',
                        'payment_type' => '1',
                        'date_create' => $now,
                        'user_create' => $currentUser,
                        'date_update' => $now,
                        'user_update' => $currentUser,
                        'hide' => '0',
                    ]
                );
            }

            $paketLabel = $selectedPackage
                ? ($selectedPackage->name . ' (' . $selectedPackage->speed . ' - Rp ' . number_format((float) $selectedPackage->price, 0, ',', '.') . '/bln)')
                : ($bw
                    ? ($bw->nominal_bandwith . ' Mbps - Rp ' . number_format((float) $bw->harga_bandwith, 0, ',', '.'))
                    : $bandwithKode);

            return [
                'nomor_internet' => $nomorInternet,
                'nama_pelanggan' => $validated['nama_pelanggan'],
                'nomor_hp' => $validated['nomor_hp'],
                'paket_label' => $paketLabel,
            ];
        });

        return redirect()
            ->route('daftar.index')
            ->with('success_registration', $registrationResult);
    }

    public function getKota(string $provinsi): JsonResponse
    {
        $kota = DB::connection('ims')->table('m_wilayah')
            ->where('kode_wilayah_provinsi', $provinsi)
            ->select('kode_wilayah_kota', 'nama_kota')
            ->distinct()
            ->orderBy('nama_kota')
            ->get();

        return response()->json($kota);
    }

    public function getKecamatan(string $kota): JsonResponse
    {
        $kecamatan = DB::connection('ims')->table('m_wilayah')
            ->where('kode_wilayah_kota', $kota)
            ->select('kode_wilayah_kecamatan', 'nama_kecamatan')
            ->distinct()
            ->orderBy('nama_kecamatan')
            ->get();

        return response()->json($kecamatan);
    }

    public function getKelurahan(string $kecamatan): JsonResponse
    {
        $kelurahan = DB::connection('ims')->table('m_wilayah')
            ->where('kode_wilayah_kecamatan', $kecamatan)
            ->select('kode_wilayah_kelurahan', 'nama_kelurahan')
            ->distinct()
            ->orderBy('nama_kelurahan')
            ->get();

        return response()->json($kelurahan);
    }

    private function generateNomorInternet(): string
    {
        $ims = DB::connection('ims');

        $lastRow = $ims->table('trx_batchjob_register')
            ->where('nomor_internet', 'like', '%' . date('y'))
            ->orWhere('nomor_internet', 'regexp', '^[0-9]+$')
            ->orderByRaw('CAST(nomor_internet AS UNSIGNED) DESC')
            ->first();

        if ($lastRow && is_numeric($lastRow->nomor_internet)) {
            $next = ((int) $lastRow->nomor_internet) + 1;
            while ($ims->table('trx_batchjob_register')->where('nomor_internet', (string) $next)->exists()) {
                $next++;
            }
            return (string) $next;
        }

        $count = $ims->table('trx_batchjob_register')->count() + 1;
        $num = '1' . str_pad((string) $count, 6, '0', STR_PAD_LEFT) . date('y');
        while ($ims->table('trx_batchjob_register')->where('nomor_internet', $num)->exists()) {
            $count++;
            $num = '1' . str_pad((string) $count, 6, '0', STR_PAD_LEFT) . date('y');
        }

        return $num;
    }

    private function saveUpload(
        Request $request,
        string $field,
        string $prefix,
        string $nomorInternet,
        string $uploadDir,
        string $imsUploadDir
    ): ?string {
        if (!$request->hasFile($field)) {
            return null;
        }

        $file = $request->file($field);
        if (!$file || !$file->isValid()) {
            return null;
        }

        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg');
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], true)) {
            $ext = 'jpg';
        }

        $cleanNomor = preg_replace('/[^a-zA-Z0-9]/', '_', $nomorInternet);
        $filename = $prefix . '_' . $cleanNomor . '_' . time() . '.' . $ext;
        $file->move($uploadDir, $filename);

        if (is_dir($imsUploadDir)) {
            @copy($uploadDir . DIRECTORY_SEPARATOR . $filename, $imsUploadDir . DIRECTORY_SEPARATOR . $filename);
        }

        return $filename;
    }
}
