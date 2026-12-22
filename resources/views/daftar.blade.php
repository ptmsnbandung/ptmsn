<x-layouts.app>
    <section class="relative pt-28 sm:pt-32 pb-12 sm:pb-16 px-4 sm:px-6 lg:px-8 overflow-hidden" style="background: radial-gradient(circle at 50% 20%, #0c2340 0%, #07172e 65%, #050d1a 100%);">
        <div class="absolute inset-0 pointer-events-none opacity-15" style="background-image: radial-gradient(rgba(56, 189, 248, 0.35) 1px, transparent 1px); background-size: 32px 32px;"></div>
        <div class="max-w-5xl mx-auto relative z-10 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-[#38bdf8] text-xs font-semibold mb-5 transition">
                <iconify-icon icon="solar:arrow-left-linear" width="16"></iconify-icon>
                <span>Kembali ke Beranda</span>
            </a>
            <h1 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-white tracking-tight mb-3">
                Formulir Pendaftaran Internet
            </h1>
            <p class="text-slate-300 text-sm sm:text-base max-w-2xl mx-auto">
                Lengkapi data diri dan lokasi pemasangan Anda. Tim kami akan segera memverifikasi pengajuan dan menghubungi Anda untuk jadwal instalasi.
            </p>
        </div>
    </section>

    <section class="py-10 sm:py-14 px-4 sm:px-6 lg:px-8 bg-slate-100">
        <div class="max-w-5xl mx-auto">
            @if (session('success_registration'))
                @php($reg = session('success_registration'))
                <div class="bg-white rounded-3xl shadow-[0_14px_35px_-5px_rgba(7,23,46,0.14)] border-2 border-emerald-400 p-6 sm:p-10 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-5">
                        <iconify-icon icon="solar:check-circle-bold" width="40"></iconify-icon>
                    </div>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-slate-900 mb-2">
                        Pendaftaran Berhasil Dikirim!
                    </h2>
                    <p class="text-slate-600 text-sm sm:text-base max-w-xl mx-auto mb-6">
                        Terima kasih, <strong>{{ $reg['nama_pelanggan'] }}</strong>. Pengajuan pemasangan internet Anda telah masuk ke sistem kami dan sedang menunggu verifikasi tim teknik.
                    </p>

                    <div class="max-w-md mx-auto bg-slate-50 border border-slate-200 rounded-2xl p-5 text-left space-y-3 mb-8">
                        <div class="flex items-center justify-between gap-4">
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nomor Internet</span>
                            <span class="font-mono font-bold text-base text-[#0284c7]">{{ $reg['nomor_internet'] }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Paket Dipilih</span>
                            <span class="text-sm font-semibold text-slate-800 text-right">{{ $reg['paket_label'] }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nomor WhatsApp</span>
                            <span class="font-mono text-sm text-slate-800">{{ $reg['nomor_hp'] }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row flex-wrap items-center justify-center gap-3">
                        <a href="https://portal.ptmsn.co.id" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-[#0284c7] hover:bg-[#07172e] text-white font-heading font-bold text-sm shadow-md shadow-sky-500/20 transition">
                            <iconify-icon icon="solar:user-circle-bold" width="18"></iconify-icon>
                            <span>Cek Status di Portal Pelanggan</span>
                        </a>
                        <a href="https://wa.me/{{ config('company.whatsapp') }}?text={{ urlencode('Halo PT Media Solusi Network, saya baru saja mendaftar dengan Nomor Internet ' . $reg['nomor_internet'] . ' atas nama ' . $reg['nama_pelanggan'] . '.') }}" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-[#25D366] hover:bg-[#20ba5a] text-white font-heading font-bold text-sm transition">
                            <iconify-icon icon="solar:chat-round-dots-bold" width="18"></iconify-icon>
                            <span>Konfirmasi via WhatsApp</span>
                        </a>
                        <a href="{{ route('home') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full border-2 border-slate-300 hover:border-slate-400 text-slate-700 font-heading font-bold text-sm transition">
                            Kembali ke Beranda
                        </a>
                    </div>
                    <script>try { localStorage.removeItem('ptmsn_self_reg_draft_v1'); } catch (e) {}</script>
                </div>
            @else
                @if ($errors->any())
                    <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-200 p-4 sm:p-5 text-rose-800">
                        <div class="font-heading font-bold text-sm mb-1.5 flex items-center gap-2">
                            <iconify-icon icon="solar:danger-triangle-bold" width="18"></iconify-icon>
                            <span>Mohon periksa kembali isian formulir Anda:</span>
                        </div>
                        <ul class="list-disc list-inside text-xs sm:text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- 3-Step Progress Indicator -->
                <div class="mb-6 bg-white rounded-2xl border-2 border-slate-300/90 shadow-sm p-3.5 sm:p-4" id="wizardProgressBar">
                    <div class="grid grid-cols-3 gap-2 sm:gap-4">
                        <button type="button" data-step-btn="1" class="step-pill flex items-center gap-2 sm:gap-3 px-2.5 sm:px-4 py-2 rounded-xl text-left transition cursor-pointer bg-sky-50 border-2 border-[#0284c7]">
                            <span class="step-num w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#0284c7] text-white font-mono font-bold text-xs sm:text-sm flex items-center justify-center shrink-0">1</span>
                            <div class="min-w-0">
                                <div class="text-[10px] uppercase tracking-wider font-semibold text-[#0284c7]">Langkah 1</div>
                                <div class="text-xs sm:text-sm font-heading font-bold text-slate-900 truncate">Identitas</div>
                            </div>
                        </button>
                        <button type="button" data-step-btn="2" class="step-pill flex items-center gap-2 sm:gap-3 px-2.5 sm:px-4 py-2 rounded-xl text-left transition cursor-pointer bg-slate-50 border-2 border-slate-200">
                            <span class="step-num w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-slate-200 text-slate-600 font-mono font-bold text-xs sm:text-sm flex items-center justify-center shrink-0">2</span>
                            <div class="min-w-0">
                                <div class="text-[10px] uppercase tracking-wider font-semibold text-slate-500">Langkah 2</div>
                                <div class="text-xs sm:text-sm font-heading font-bold text-slate-600 truncate">Pilih Paket</div>
                            </div>
                        </button>
                        <button type="button" data-step-btn="3" class="step-pill flex items-center gap-2 sm:gap-3 px-2.5 sm:px-4 py-2 rounded-xl text-left transition cursor-pointer bg-slate-50 border-2 border-slate-200">
                            <span class="step-num w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-slate-200 text-slate-600 font-mono font-bold text-xs sm:text-sm flex items-center justify-center shrink-0">3</span>
                            <div class="min-w-0">
                                <div class="text-[10px] uppercase tracking-wider font-semibold text-slate-500">Langkah 3</div>
                                <div class="text-xs sm:text-sm font-heading font-bold text-slate-600 truncate">Lokasi &amp; Foto</div>
                            </div>
                        </button>
                    </div>
                </div>

                <form action="{{ route('daftar.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8" id="selfRegistrationForm">
                    @csrf

                    <!-- 1. Data Identitas Pelanggan -->
                    <div class="wizard-step bg-white rounded-3xl shadow-[0_10px_30px_-5px_rgba(7,23,46,0.12),0_4px_12px_-2px_rgba(2,132,199,0.08)] border-2 border-slate-300/90 p-6 sm:p-8" data-step="1">
                        <div class="flex items-center gap-3 pb-4 mb-6 border-b border-slate-200">
                            <div class="w-10 h-10 rounded-xl bg-sky-50 text-[#0284c7] flex items-center justify-center shrink-0">
                                <iconify-icon icon="solar:user-id-bold" width="22"></iconify-icon>
                            </div>
                            <div>
                                <h2 class="font-heading font-bold text-lg sm:text-xl text-slate-900">1. Data Identitas Pelanggan</h2>
                                <p class="text-xs text-slate-500">Isi sesuai KTP / identitas resmi pemohon</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">NIK (16 Digit) <span class="text-rose-500">*</span></label>
                                <input type="text" name="nik_penduduk" value="{{ old('nik_penduduk') }}" maxlength="16" minlength="16" inputmode="numeric" required placeholder="Contoh: 3204xxxxxxxxxxxx" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0284c7] focus:ring-2 focus:ring-[#38bdf8]/25 outline-none font-mono text-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap / Perusahaan <span class="text-rose-500">*</span></label>
                                <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" required placeholder="Nama sesuai KTP" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0284c7] focus:ring-2 focus:ring-[#38bdf8]/25 outline-none text-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis Kelamin <span class="text-rose-500">*</span></label>
                                <div class="grid grid-cols-2 gap-3">
                                    <label class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl border border-slate-300 cursor-pointer hover:border-[#0284c7] has-[:checked]:border-[#0284c7] has-[:checked]:bg-sky-50/70">
                                        <input type="radio" name="jenis_kelamin" value="1" {{ old('jenis_kelamin', '1') == '1' ? 'checked' : '' }} class="accent-[#0284c7]">
                                        <span class="text-sm font-medium text-slate-700">Laki-laki</span>
                                    </label>
                                    <label class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl border border-slate-300 cursor-pointer hover:border-[#0284c7] has-[:checked]:border-[#0284c7] has-[:checked]:bg-sky-50/70">
                                        <input type="radio" name="jenis_kelamin" value="2" {{ old('jenis_kelamin') == '2' ? 'checked' : '' }} class="accent-[#0284c7]">
                                        <span class="text-sm font-medium text-slate-700">Perempuan</span>
                                    </label>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0284c7] focus:ring-2 focus:ring-[#38bdf8]/25 outline-none text-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor HP / WhatsApp Utama <span class="text-rose-500">*</span></label>
                                <input type="tel" name="nomor_hp" value="{{ old('nomor_hp') }}" required placeholder="08xxxxxxxxxx" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0284c7] focus:ring-2 focus:ring-[#38bdf8]/25 outline-none font-mono text-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor HP Cadangan</label>
                                <input type="tel" name="nomor_hp_2" value="{{ old('nomor_hp_2') }}" placeholder="Opsional" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0284c7] focus:ring-2 focus:ring-[#38bdf8]/25 outline-none font-mono text-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0284c7] focus:ring-2 focus:ring-[#38bdf8]/25 outline-none text-sm">
                            </div>

                            <div class="flex flex-col justify-end">
                                <label class="inline-flex items-center gap-2.5 text-sm font-medium text-slate-700 cursor-pointer mb-2">
                                    <input type="checkbox" name="is_corporate" value="1" id="isCorporateCheck" {{ old('is_corporate') ? 'checked' : '' }} class="w-4 h-4 rounded accent-[#0284c7]">
                                    <span>Daftar sebagai Pelanggan Korporat / Instansi</span>
                                </label>
                                <input type="text" name="pic" id="picInput" value="{{ old('pic') }}" placeholder="Nama PIC Perusahaan / Instansi" class="{{ old('is_corporate') ? '' : 'hidden' }} w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0284c7] focus:ring-2 focus:ring-[#38bdf8]/25 outline-none text-sm">
                            </div>
                        </div>

                        <!-- Alamat KTP -->
                        <div class="mt-6 pt-6 border-t border-slate-100">
                            <h3 class="text-sm font-heading font-bold text-slate-800 mb-4">Alamat Sesuai KTP</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Provinsi KTP</label>
                                    <select id="provinsiKtp" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:border-[#0284c7] outline-none">
                                        <option value="">Pilih Provinsi</option>
                                        @foreach ($provinces as $prov)
                                            <option value="{{ $prov->kode_wilayah_provinsi }}">{{ $prov->nama_provinsi }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kota / Kabupaten KTP</label>
                                    <select id="kotaKtp" disabled class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white disabled:bg-slate-100 text-sm focus:border-[#0284c7] outline-none">
                                        <option value="">Pilih Kota/Kabupaten</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kecamatan KTP</label>
                                    <select id="kecamatanKtp" disabled class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white disabled:bg-slate-100 text-sm focus:border-[#0284c7] outline-none">
                                        <option value="">Pilih Kecamatan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kelurahan / Desa KTP</label>
                                    <select name="kode_wilayah_kelurahan_ktp" id="kelurahanKtp" disabled class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white disabled:bg-slate-100 text-sm focus:border-[#0284c7] outline-none">
                                        <option value="">Pilih Kelurahan</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">RT</label>
                                    <input type="text" name="rt_ktp" id="rtKtp" value="{{ old('rt_ktp') }}" maxlength="5" placeholder="01" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono text-sm focus:border-[#0284c7] outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">RW</label>
                                    <input type="text" name="rw_ktp" id="rwKtp" value="{{ old('rw_ktp') }}" maxlength="5" placeholder="01" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono text-sm focus:border-[#0284c7] outline-none">
                                </div>
                                <div class="md:col-span-4">
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Alamat Lengkap KTP</label>
                                    <input type="text" name="alamat_ktp" id="alamatKtp" value="{{ old('alamat_ktp') }}" placeholder="Nama jalan, perumahan, blok, dll" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-[#0284c7] outline-none">
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 pt-6 border-t border-slate-200 flex items-center justify-end">
                            <button type="button" data-next-step="2" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3 rounded-full bg-[#0284c7] hover:bg-[#07172e] text-white font-heading font-bold text-sm shadow-md transition cursor-pointer">
                                <span>Lanjut ke Pilih Paket</span>
                                <iconify-icon icon="solar:arrow-right-linear" width="18"></iconify-icon>
                            </button>
                        </div>
                    </div>

                    <!-- 2. Paket Layanan -->
                    <div class="wizard-step hidden bg-white rounded-3xl shadow-[0_10px_30px_-5px_rgba(7,23,46,0.12),0_4px_12px_-2px_rgba(2,132,199,0.08)] border-2 border-slate-300/90 p-6 sm:p-8" data-step="2">
                        <div class="flex items-center gap-3 pb-4 mb-6 border-b border-slate-200">
                            <div class="w-10 h-10 rounded-xl bg-sky-50 text-[#0284c7] flex items-center justify-center shrink-0">
                                <iconify-icon icon="solar:wi-fi-router-bold" width="22"></iconify-icon>
                            </div>
                            <div>
                                <h2 class="font-heading font-bold text-lg sm:text-xl text-slate-900">2. Pilihan Paket Rumahan</h2>
                                <p class="text-xs text-slate-500">Pilih salah satu paket internet fiber optic untuk rumah Anda</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                            @foreach ($paketList as $pkg)
                                @php($pkgFeatures = is_array($pkg->features ?? null) && count($pkg->features) ? $pkg->features : ['Unlimited Akses (Tanpa FUP)', 'Fast Fiber Optic', 'Termasuk Modem WiFi ONT', 'Bantuan CS 24/7'])
                                <label class="group relative flex flex-col justify-between p-3.5 sm:p-5 rounded-2xl border-2 border-slate-300 bg-white shadow-sm cursor-pointer transition-all hover:border-[#38bdf8] hover:shadow-md hover:bg-sky-50/30 has-[:checked]:border-[#0284c7] has-[:checked]:bg-sky-50/80 has-[:checked]:shadow-[0_8px_20px_-4px_rgba(2,132,199,0.28)] has-[:checked]:ring-2 has-[:checked]:ring-[#38bdf8]/35">
                                    <input
                                        type="radio"
                                        name="kode_bandwith"
                                        value="{{ $pkg->id }}"
                                        data-name="{{ $pkg->name }}"
                                        data-speed="{{ $pkg->speed }}"
                                        data-price="Rp {{ number_format((float) $pkg->price, 0, ',', '.') }}/bln"
                                        data-features='@json($pkgFeatures)'
                                        {{ (string) old('kode_bandwith') === (string) $pkg->id ? 'checked' : '' }}
                                        required
                                        class="sr-only"
                                    >

                                    <div>
                                        <div class="flex flex-wrap items-center justify-between gap-1.5 mb-2">
                                            <span class="text-[10px] sm:text-[11px] font-heading font-bold uppercase tracking-wider text-[#0284c7]">{{ $pkg->name }}</span>
                                            @if ($pkg->is_popular)
                                                <span class="px-1.5 sm:px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 text-[9px] sm:text-[10px] font-bold uppercase">Terlaris</span>
                                            @endif
                                        </div>

                                        <div class="font-heading font-extrabold text-lg sm:text-2xl text-slate-900 mb-1">
                                            {{ $pkg->speed }}
                                        </div>
                                        <div class="font-mono text-xs sm:text-sm font-bold text-[#0284c7] mb-3">
                                            Rp {{ number_format((float) $pkg->price, 0, ',', '.') }}<span class="text-[10px] sm:text-xs font-sans font-normal text-slate-500">/bln</span>
                                        </div>
                                    </div>

                                    <div class="pt-2.5 sm:pt-3 border-t border-slate-200/80 flex items-center justify-between gap-1.5 text-[10px] sm:text-xs font-semibold text-slate-600 group-has-[:checked]:text-[#0284c7]">
                                        <span>Unlimited Tanpa FUP</span>
                                        <span class="w-5 h-5 shrink-0 rounded-full border-2 border-slate-300 flex items-center justify-center transition-colors group-has-[:checked]:border-[#0284c7] group-has-[:checked]:bg-[#0284c7] group-has-[:checked]:text-white">
                                            <svg class="w-3 h-3 opacity-0 group-has-[:checked]:opacity-100 transition-opacity" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                        </span>
                                    </div>
                                </label>
                            @endforeach
                        </div>

                        <!-- Keterangan Paket Dipilih -->
                        <div id="selectedPackageDetail" class="hidden mt-5 rounded-2xl border-2 border-sky-200 bg-sky-50/70 p-4 sm:p-5">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 mb-3 border-b border-sky-200/80">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-7 h-7 rounded-lg bg-[#0284c7] text-white flex items-center justify-center shrink-0">
                                        <iconify-icon icon="solar:check-circle-bold" width="17"></iconify-icon>
                                    </span>
                                    <div>
                                        <div class="text-[11px] font-semibold uppercase tracking-wider text-[#0284c7]">Paket Dipilih</div>
                                        <div class="font-heading font-extrabold text-sm sm:text-base text-slate-900" id="detailPkgTitle">-</div>
                                    </div>
                                </div>
                                <div class="font-mono font-bold text-sm sm:text-base text-[#0284c7]" id="detailPkgPrice">-</div>
                            </div>
                            <ul id="detailPkgFeatures" class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs sm:text-sm text-slate-700"></ul>
                        </div>

                        <div class="mt-8 pt-6 border-t border-slate-200 flex flex-col-reverse sm:flex-row items-center justify-between gap-3">
                            <button type="button" data-prev-step="1" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full border-2 border-slate-300 hover:border-slate-400 text-slate-700 font-heading font-bold text-sm transition cursor-pointer">
                                <iconify-icon icon="solar:arrow-left-linear" width="18"></iconify-icon>
                                <span>Kembali</span>
                            </button>
                            <button type="button" data-next-step="3" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3 rounded-full bg-[#0284c7] hover:bg-[#07172e] text-white font-heading font-bold text-sm shadow-md transition cursor-pointer">
                                <span>Lanjut ke Lokasi &amp; Dokumen</span>
                                <iconify-icon icon="solar:arrow-right-linear" width="18"></iconify-icon>
                            </button>
                        </div>
                    </div>

                    <!-- 3. Lokasi Pemasangan -->
                    <div class="wizard-step hidden bg-white rounded-3xl shadow-[0_10px_30px_-5px_rgba(7,23,46,0.12),0_4px_12px_-2px_rgba(2,132,199,0.08)] border-2 border-slate-300/90 p-6 sm:p-8" data-step="3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 mb-6 border-b border-slate-200">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-sky-50 text-[#0284c7] flex items-center justify-center shrink-0">
                                    <iconify-icon icon="solar:map-point-bold" width="22"></iconify-icon>
                                </div>
                                <div>
                                    <h2 class="font-heading font-bold text-lg sm:text-xl text-slate-900">3. Lokasi Pemasangan</h2>
                                    <p class="text-xs text-slate-500">Alamat tujuan instalasi perangkat internet</p>
                                </div>
                            </div>

                            <label class="inline-flex items-center gap-2 text-xs font-semibold text-[#0284c7] cursor-pointer bg-sky-50 px-3.5 py-2 rounded-full border border-sky-200">
                                <input type="checkbox" id="sameAsKtpCheck" class="rounded accent-[#0284c7]">
                                <span>Samakan dengan alamat KTP</span>
                            </label>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Provinsi Pasang <span class="text-rose-500">*</span></label>
                                <select id="provinsiPasang" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:border-[#0284c7] outline-none">
                                    <option value="">Pilih Provinsi</option>
                                    @foreach ($provinces as $prov)
                                        <option value="{{ $prov->kode_wilayah_provinsi }}">{{ $prov->nama_provinsi }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Kota / Kabupaten Pasang <span class="text-rose-500">*</span></label>
                                <select id="kotaPasang" disabled required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white disabled:bg-slate-100 text-sm focus:border-[#0284c7] outline-none">
                                    <option value="">Pilih Kota/Kabupaten</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Kecamatan Pasang <span class="text-rose-500">*</span></label>
                                <select id="kecamatanPasang" disabled required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white disabled:bg-slate-100 text-sm focus:border-[#0284c7] outline-none">
                                    <option value="">Pilih Kecamatan</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Kelurahan / Desa Pasang <span class="text-rose-500">*</span></label>
                                <select name="kode_wilayah_kelurahan_pasang" id="kelurahanPasang" disabled required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white disabled:bg-slate-100 text-sm focus:border-[#0284c7] outline-none">
                                    <option value="">Pilih Kelurahan</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-6 gap-4 mb-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">RT</label>
                                <input type="text" name="rt_pasang" id="rtPasang" value="{{ old('rt_pasang') }}" maxlength="5" placeholder="01" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono text-sm focus:border-[#0284c7] outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">RW</label>
                                <input type="text" name="rw_pasang" id="rwPasang" value="{{ old('rw_pasang') }}" maxlength="5" placeholder="01" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono text-sm focus:border-[#0284c7] outline-none">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Bangunan <span class="text-rose-500">*</span></label>
                                <select name="jenis_bangunan" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:border-[#0284c7] outline-none">
                                    <option value="">Pilih Jenis Bangunan</option>
                                    @foreach ($bangunanList as $b)
                                        <option value="{{ $b->jenis_bangunan }}" {{ old('jenis_bangunan') == $b->jenis_bangunan ? 'selected' : '' }}>{{ $b->jenis_bangunan }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Rumah / Unit</label>
                                <input type="text" name="nomor_bangunan" value="{{ old('nomor_bangunan') }}" placeholder="Contoh: No. 12A" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-[#0284c7] outline-none">
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Lengkap Pemasangan <span class="text-rose-500">*</span></label>
                            <textarea name="alamat_pasang" id="alamatPasang" rows="2" required placeholder="Nama jalan, komplek/perumahan, blok, patokan terdekat" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-[#0284c7] outline-none">{{ old('alamat_pasang') }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
                            <label for="fotoKtpInput" class="group relative flex flex-col items-center justify-center text-center p-5 rounded-2xl border-2 border-dashed border-slate-300 hover:border-[#0284c7] bg-slate-50/80 hover:bg-sky-50/50 transition-all cursor-pointer">
                                <input type="file" id="fotoKtpInput" name="foto_ktp" accept=".jpg,.jpeg,.png,.webp,.pdf" class="sr-only">
                                <div id="fotoKtpEmpty" class="flex flex-col items-center">
                                    <div class="w-11 h-11 rounded-xl bg-sky-100/80 text-[#0284c7] flex items-center justify-center mb-2.5 group-hover:scale-105 transition-transform">
                                        <iconify-icon icon="solar:card-2-bold" width="24"></iconify-icon>
                                    </div>
                                    <span class="text-xs sm:text-sm font-heading font-bold text-slate-800">Upload Foto KTP <span class="font-normal text-slate-500">(Opsional)</span></span>
                                    <span class="text-[11px] text-slate-500 mt-1">Klik untuk pilih file • JPG, PNG, WEBP, PDF (Maks 5MB)</span>
                                </div>
                                <img id="fotoKtpPreview" src="" alt="Preview KTP" class="hidden max-h-28 rounded-xl object-contain border border-slate-200 mb-2 shadow-xs">
                                <span id="fotoKtpName" class="hidden text-xs font-mono font-semibold text-[#0284c7] break-all"></span>
                            </label>

                            <label for="fotoRumahInput" class="group relative flex flex-col items-center justify-center text-center p-5 rounded-2xl border-2 border-dashed border-slate-300 hover:border-[#0284c7] bg-slate-50/80 hover:bg-sky-50/50 transition-all cursor-pointer">
                                <input type="file" id="fotoRumahInput" name="foto_rumah" accept=".jpg,.jpeg,.png,.webp,.pdf" class="sr-only">
                                <div id="fotoRumahEmpty" class="flex flex-col items-center">
                                    <div class="w-11 h-11 rounded-xl bg-sky-100/80 text-[#0284c7] flex items-center justify-center mb-2.5 group-hover:scale-105 transition-transform">
                                        <iconify-icon icon="solar:home-smile-bold" width="24"></iconify-icon>
                                    </div>
                                    <span class="text-xs sm:text-sm font-heading font-bold text-slate-800">Upload Foto Rumah / Lokasi <span class="font-normal text-slate-500">(Opsional)</span></span>
                                    <span class="text-[11px] text-slate-500 mt-1">Klik untuk pilih file • JPG, PNG, WEBP, PDF (Maks 5MB)</span>
                                </div>
                                <img id="fotoRumahPreview" src="" alt="Preview Rumah" class="hidden max-h-28 rounded-xl object-contain border border-slate-200 mb-2 shadow-xs">
                                <span id="fotoRumahName" class="hidden text-xs font-mono font-semibold text-[#0284c7] break-all"></span>
                            </label>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Tambahan</label>
                            <input type="text" name="note_request" value="{{ old('note_request') }}" placeholder="Jadwal survey atau permintaan khusus" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-[#0284c7] outline-none">
                        </div>

                        <div class="mt-8 pt-6 border-t border-slate-200 flex flex-col gap-4">
                            <p class="text-xs text-slate-500">
                                Dengan mengirim formulir ini, Anda menyetujui tim PT Media Solusi Network untuk menghubungi Anda terkait verifikasi dan pemasangan layanan.
                            </p>
                            <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-3">
                                <button type="button" data-prev-step="2" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full border-2 border-slate-300 hover:border-slate-400 text-slate-700 font-heading font-bold text-sm transition cursor-pointer">
                                    <iconify-icon icon="solar:arrow-left-linear" width="18"></iconify-icon>
                                    <span>Kembali</span>
                                </button>
                                <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-full bg-[#0284c7] hover:bg-[#07172e] text-white font-heading font-bold text-sm shadow-lg shadow-sky-500/25 transition cursor-pointer shrink-0">
                                    <iconify-icon icon="solar:plain-bold" width="18"></iconify-icon>
                                    <span>Kirim Pendaftaran</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const DRAFT_KEY = 'ptmsn_self_reg_draft_v1';
            const regForm = document.getElementById('selfRegistrationForm');
            let isRestoringDraft = false;
            let currentStep = 1;
            const steps = Array.from(document.querySelectorAll('.wizard-step'));
            const pills = Array.from(document.querySelectorAll('[data-step-btn]'));
            const progressBar = document.getElementById('wizardProgressBar');

            function validateStep(stepNumber) {
                const panel = steps.find(el => Number(el.dataset.step) === stepNumber);
                if (!panel) return true;

                if (stepNumber === 2) {
                    const checkedPaket = panel.querySelector('input[name="kode_bandwith"]:checked');
                    if (!checkedPaket) {
                        alert('Silakan pilih salah satu paket internet terlebih dahulu.');
                        return false;
                    }
                    return true;
                }

                const fields = Array.from(panel.querySelectorAll('input, select, textarea')).filter(el => !el.disabled && el.type !== 'hidden');
                for (const field of fields) {
                    if (!field.checkValidity()) {
                        field.reportValidity();
                        return false;
                    }
                }
                return true;
            }

            function showStep(stepNumber, shouldScroll = true, shouldSave = true) {
                currentStep = stepNumber;
                steps.forEach(el => {
                    el.classList.toggle('hidden', Number(el.dataset.step) !== stepNumber);
                });

                pills.forEach(pill => {
                    const s = Number(pill.dataset.stepBtn);
                    const num = pill.querySelector('.step-num');
                    const isActive = s === stepNumber;
                    const isDone = s < stepNumber;

                    pill.className = 'step-pill flex items-center gap-2 sm:gap-3 px-2.5 sm:px-4 py-2 rounded-xl text-left transition cursor-pointer border-2 ' +
                        (isActive ? 'bg-sky-50 border-[#0284c7]' : (isDone ? 'bg-emerald-50/70 border-emerald-400' : 'bg-slate-50 border-slate-200'));

                    if (num) {
                        num.className = 'step-num w-7 h-7 sm:w-8 sm:h-8 rounded-full font-mono font-bold text-xs sm:text-sm flex items-center justify-center shrink-0 ' +
                            (isActive ? 'bg-[#0284c7] text-white' : (isDone ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-600'));
                    }
                });

                if (shouldScroll && progressBar) {
                    progressBar.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }

                if (shouldSave && typeof saveDraft === 'function') {
                    saveDraft();
                }
            }

            document.querySelectorAll('[data-next-step]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const next = Number(btn.dataset.nextStep);
                    if (validateStep(currentStep)) {
                        showStep(next);
                    }
                });
            });

            document.querySelectorAll('[data-prev-step]').forEach(btn => {
                btn.addEventListener('click', () => {
                    showStep(Number(btn.dataset.prevStep));
                });
            });

            pills.forEach(pill => {
                pill.addEventListener('click', () => {
                    const target = Number(pill.dataset.stepBtn);
                    if (target <= currentStep || validateStep(currentStep)) {
                        showStep(target);
                    }
                });
            });

            const detailBox = document.getElementById('selectedPackageDetail');
            const detailTitle = document.getElementById('detailPkgTitle');
            const detailPrice = document.getElementById('detailPkgPrice');
            const detailFeatures = document.getElementById('detailPkgFeatures');
            const packageRadios = Array.from(document.querySelectorAll('input[name="kode_bandwith"]'));

            function renderPackageDetail(radio) {
                if (!detailBox || !detailTitle || !detailPrice || !detailFeatures || !radio) return;
                detailTitle.textContent = `${radio.dataset.name || ''} • ${radio.dataset.speed || ''}`;
                detailPrice.textContent = radio.dataset.price || '';
                let features = [];
                try {
                    features = JSON.parse(radio.dataset.features || '[]');
                } catch (e) {
                    features = [];
                }
                detailFeatures.innerHTML = '';
                features.forEach(item => {
                    const li = document.createElement('li');
                    li.className = 'flex items-center gap-2';
                    li.innerHTML = '<iconify-icon icon="solar:check-circle-bold" width="16" class="text-emerald-600 shrink-0"></iconify-icon><span></span>';
                    li.querySelector('span').textContent = item;
                    detailFeatures.appendChild(li);
                });
                detailBox.classList.remove('hidden');
            }

            packageRadios.forEach(radio => {
                radio.addEventListener('change', () => {
                    if (radio.checked) renderPackageDetail(radio);
                });
                if (radio.checked) {
                    renderPackageDetail(radio);
                }
            });

            const isCorpCheck = document.getElementById('isCorporateCheck');

            function bindUploadPreview(inputId, emptyId, previewId, nameId) {
                const input = document.getElementById(inputId);
                const empty = document.getElementById(emptyId);
                const preview = document.getElementById(previewId);
                const nameEl = document.getElementById(nameId);
                if (!input || !empty || !preview || !nameEl) return;

                input.addEventListener('change', () => {
                    const file = input.files && input.files[0];
                    if (!file) {
                        empty.classList.remove('hidden');
                        preview.classList.add('hidden');
                        nameEl.classList.add('hidden');
                        return;
                    }
                    empty.classList.add('hidden');
                    nameEl.textContent = file.name;
                    nameEl.classList.remove('hidden');

                    if (file.type && file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = e => {
                            preview.src = e.target.result;
                            preview.classList.remove('hidden');
                        };
                        reader.readAsDataURL(file);
                    } else {
                        preview.classList.add('hidden');
                    }
                });
            }

            bindUploadPreview('fotoKtpInput', 'fotoKtpEmpty', 'fotoKtpPreview', 'fotoKtpName');
            bindUploadPreview('fotoRumahInput', 'fotoRumahEmpty', 'fotoRumahPreview', 'fotoRumahName');
            const picInput = document.getElementById('picInput');
            if (isCorpCheck && picInput) {
                isCorpCheck.addEventListener('change', () => {
                    picInput.classList.toggle('hidden', !isCorpCheck.checked);
                });
            }

            const daftarApiBase = @json(url('/daftar'));

            async function loadOptions(url, selectEl, valueKey, labelKey, placeholder) {
                selectEl.innerHTML = `<option value="">Memuat...</option>`;
                selectEl.disabled = true;
                try {
                    const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) throw new Error(`HTTP ${res.status}`);
                    const items = await res.json();
                    selectEl.innerHTML = `<option value="">${placeholder}</option>`;
                    items.forEach(item => {
                        const opt = document.createElement('option');
                        opt.value = item[valueKey];
                        opt.textContent = item[labelKey];
                        selectEl.appendChild(opt);
                    });
                    selectEl.disabled = false;
                } catch (e) {
                    console.error('Gagal memuat wilayah:', url, e);
                    selectEl.innerHTML = `<option value="">Gagal memuat data</option>`;
                    selectEl.disabled = false;
                }
            }

            function bindCascade(provId, kotaId, kecId, kelId) {
                const prov = document.getElementById(provId);
                const kota = document.getElementById(kotaId);
                const kec = document.getElementById(kecId);
                const kel = document.getElementById(kelId);
                if (!prov || !kota || !kec || !kel) return;

                prov.addEventListener('change', () => {
                    kec.innerHTML = '<option value="">Pilih Kecamatan</option>';
                    kec.disabled = true;
                    kel.innerHTML = '<option value="">Pilih Kelurahan</option>';
                    kel.disabled = true;
                    if (!prov.value) {
                        kota.innerHTML = '<option value="">Pilih Kota/Kabupaten</option>';
                        kota.disabled = true;
                        return;
                    }
                    loadOptions(`${daftarApiBase}/kota/${encodeURIComponent(prov.value)}`, kota, 'kode_wilayah_kota', 'nama_kota', 'Pilih Kota/Kabupaten');
                });

                kota.addEventListener('change', () => {
                    kel.innerHTML = '<option value="">Pilih Kelurahan</option>';
                    kel.disabled = true;
                    if (!kota.value) {
                        kec.innerHTML = '<option value="">Pilih Kecamatan</option>';
                        kec.disabled = true;
                        return;
                    }
                    loadOptions(`${daftarApiBase}/kecamatan/${encodeURIComponent(kota.value)}`, kec, 'kode_wilayah_kecamatan', 'nama_kecamatan', 'Pilih Kecamatan');
                });

                kec.addEventListener('change', () => {
                    if (!kec.value) {
                        kel.innerHTML = '<option value="">Pilih Kelurahan</option>';
                        kel.disabled = true;
                        return;
                    }
                    loadOptions(`${daftarApiBase}/kelurahan/${encodeURIComponent(kec.value)}`, kel, 'kode_wilayah_kelurahan', 'nama_kelurahan', 'Pilih Kelurahan');
                });
            }

            bindCascade('provinsiKtp', 'kotaKtp', 'kecamatanKtp', 'kelurahanKtp');
            bindCascade('provinsiPasang', 'kotaPasang', 'kecamatanPasang', 'kelurahanPasang');

            const sameBtn = document.getElementById('sameAsKtpCheck');
            if (sameBtn) {
                sameBtn.addEventListener('change', () => {
                    if (!sameBtn.checked) return;
                    document.getElementById('rtPasang').value = document.getElementById('rtKtp').value;
                    document.getElementById('rwPasang').value = document.getElementById('rwKtp').value;
                    document.getElementById('alamatPasang').value = document.getElementById('alamatKtp').value;

                    const copySelect = (srcId, dstId) => {
                        const src = document.getElementById(srcId);
                        const dst = document.getElementById(dstId);
                        if (!src || !dst) return;
                        dst.innerHTML = src.innerHTML;
                        dst.value = src.value;
                        dst.disabled = src.disabled;
                    };
                    copySelect('provinsiKtp', 'provinsiPasang');
                    copySelect('kotaKtp', 'kotaPasang');
                    copySelect('kecamatanKtp', 'kecamatanPasang');
                    copySelect('kelurahanKtp', 'kelurahanPasang');
                    saveDraft();
                });
            }

            function saveDraft() {
                if (isRestoringDraft || !regForm) return;
                const data = {
                    step: currentStep,
                    fields: {},
                    cascade: {
                        provinsiKtp: document.getElementById('provinsiKtp')?.value || '',
                        kotaKtp: document.getElementById('kotaKtp')?.value || '',
                        kecamatanKtp: document.getElementById('kecamatanKtp')?.value || '',
                        kelurahanKtp: document.getElementById('kelurahanKtp')?.value || '',
                        provinsiPasang: document.getElementById('provinsiPasang')?.value || '',
                        kotaPasang: document.getElementById('kotaPasang')?.value || '',
                        kecamatanPasang: document.getElementById('kecamatanPasang')?.value || '',
                        kelurahanPasang: document.getElementById('kelurahanPasang')?.value || '',
                    },
                    sameAsKtp: Boolean(document.getElementById('sameAsKtpCheck')?.checked),
                };

                regForm.querySelectorAll('input, select, textarea').forEach(el => {
                    if (!el.name || el.type === 'file' || el.name === '_token') return;
                    if (el.type === 'radio') {
                        if (el.checked) data.fields[el.name] = el.value;
                    } else if (el.type === 'checkbox') {
                        data.fields[el.name] = el.checked;
                    } else {
                        data.fields[el.name] = el.value;
                    }
                });

                try {
                    localStorage.setItem(DRAFT_KEY, JSON.stringify(data));
                } catch (e) {}
            }

            async function restoreCascade(provId, kotaId, kecId, kelId, saved) {
                const prov = document.getElementById(provId);
                const kota = document.getElementById(kotaId);
                const kec = document.getElementById(kecId);
                const kel = document.getElementById(kelId);
                if (!prov || !kota || !kec || !kel || !saved[provId]) return;

                prov.value = saved[provId];
                await loadOptions(`${daftarApiBase}/kota/${encodeURIComponent(prov.value)}`, kota, 'kode_wilayah_kota', 'nama_kota', 'Pilih Kota/Kabupaten');
                if (!saved[kotaId]) return;

                kota.value = saved[kotaId];
                await loadOptions(`${daftarApiBase}/kecamatan/${encodeURIComponent(kota.value)}`, kec, 'kode_wilayah_kecamatan', 'nama_kecamatan', 'Pilih Kecamatan');
                if (!saved[kecId]) return;

                kec.value = saved[kecId];
                await loadOptions(`${daftarApiBase}/kelurahan/${encodeURIComponent(kec.value)}`, kel, 'kode_wilayah_kelurahan', 'nama_kelurahan', 'Pilih Kelurahan');
                if (saved[kelId]) kel.value = saved[kelId];
            }

            async function restoreDraft() {
                if (!regForm) return;
                let draft = null;
                try {
                    const raw = localStorage.getItem(DRAFT_KEY);
                    if (raw) draft = JSON.parse(raw);
                } catch (e) {}
                if (!draft) return;

                isRestoringDraft = true;
                try {
                    const fields = draft.fields || {};
                    Object.entries(fields).forEach(([name, val]) => {
                        const els = regForm.querySelectorAll(`[name="${CSS.escape(name)}"]`);
                        if (!els.length) return;

                        if (els[0].type === 'radio') {
                            els.forEach(r => {
                                r.checked = String(r.value) === String(val);
                                if (r.checked && name === 'kode_bandwith') {
                                    renderPackageDetail(r);
                                }
                            });
                        } else if (els[0].type === 'checkbox') {
                            els[0].checked = Boolean(val);
                        } else if (!els[0].value) {
                            els[0].value = val;
                        }
                    });

                    if (isCorpCheck && picInput) {
                        picInput.classList.toggle('hidden', !isCorpCheck.checked);
                    }
                    if (sameBtn && draft.sameAsKtp) {
                        sameBtn.checked = true;
                    }

                    if (draft.cascade) {
                        await restoreCascade('provinsiKtp', 'kotaKtp', 'kecamatanKtp', 'kelurahanKtp', draft.cascade);
                        await restoreCascade('provinsiPasang', 'kotaPasang', 'kecamatanPasang', 'kelurahanPasang', draft.cascade);
                    }

                    if (draft.step && [1, 2, 3].includes(Number(draft.step))) {
                        showStep(Number(draft.step), false, false);
                    }
                } finally {
                    isRestoringDraft = false;
                }
            }

            showStep(1, false, false);

            if (regForm) {
                regForm.addEventListener('input', saveDraft);
                regForm.addEventListener('change', saveDraft);
                restoreDraft().then(() => {
                    [['provinsiKtp', 'kotaKtp'], ['provinsiPasang', 'kotaPasang']].forEach(([pId, kId]) => {
                        const pEl = document.getElementById(pId);
                        const kEl = document.getElementById(kId);
                        if (pEl && kEl && pEl.value && kEl.disabled) {
                            pEl.dispatchEvent(new Event('change'));
                        }
                    });
                });
            }
        });
    </script>
</x-layouts.app>
