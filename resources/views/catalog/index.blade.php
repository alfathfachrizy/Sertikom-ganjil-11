@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    {{-- Hero Section: Dua kolom di desktop di atas latar primary-50 --}}
    <section class="border-b border-line bg-primary-50">
        <div class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-12 px-4 py-12 sm:px-6 md:py-20 lg:grid-cols-12 lg:px-8">
            {{-- Konten Utama Hero (Kiri) --}}
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-2 rounded-full border border-line bg-white px-4 py-1.5 text-sm font-semibold text-primary-900 shadow-sm">
                    <x-ui.icon name="sun" class="size-4 text-primary-600" />
                    <span>Wisata Edukasi &amp; Rekreasi Keluarga</span>
                </span>

                <h1 class="mt-6 font-display text-4xl font-bold leading-tight tracking-tight text-primary-900 md:text-5xl">
                    Main sepuasnya di The Nice Park Rumpin
                </h1>

                <p class="mt-4 max-w-prose text-base leading-relaxed text-ink-soft sm:text-lg">
                    Nikmati wahana Rainbow Slide, taman bermain anak yang luas, dan interaksi satwa di Mini Zoo bersama keluarga atau rombongan sekolah.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <x-ui.button href="#tiket">
                        <x-ui.icon name="ticket" class="size-5" />
                        <span>Pesan tiket sekarang</span>
                    </x-ui.button>
                    <x-ui.button variant="secondary" href="#paket-sekolah">
                        <x-ui.icon name="school" class="size-5" />
                        <span>Paket rombongan sekolah</span>
                    </x-ui.button>
                </div>
            </div>

            {{-- Panel Visual Kanan: Bentuk geometris sederhana --}}
            <div class="lg:col-span-5">
                <div class="rounded-2xl border border-line bg-white p-6 shadow-sm space-y-4">
                    <div class="flex items-center gap-4 rounded-xl border border-line bg-cream p-4">
                        <img src="{{ asset('images/logo.jpg') }}" alt="Logo The Nice Park Rumpin" class="h-16 w-16 shrink-0 rounded-full border border-line bg-white object-contain p-1">
                        <div class="min-w-0">
                            <span class="text-sm font-semibold text-ink-soft">Tiket masuk reguler</span>
                            <p class="font-display text-2xl font-bold text-primary-700">Mulai Rp 35.000</p>
                            <p class="text-sm text-ink-soft">per pengunjung</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 rounded-xl border border-line bg-primary-900 p-4 text-cream">
                        <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary-700 text-sunny-400">
                            <x-ui.icon name="clock" class="size-5" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-base font-bold text-white">Buka setiap hari</p>
                            <p class="text-sm text-cream/90">Weekday 09.00–17.45 &bull; Weekend 08.00–17.45 WIB</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 rounded-xl border border-line bg-sunny-100 p-4 text-ink">
                        <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-sunny-400 text-ink">
                            <x-ui.icon name="users" class="size-5" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-base font-bold text-ink">Diskon rombongan sekolah</p>
                            <p class="text-sm text-ink-soft">Minimal 20 peserta per kunjungan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Strip Info 3 Kolom Tipis dengan Ikon SVG --}}
    <section class="border-b border-line bg-white">
        <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 divide-y divide-line sm:grid-cols-3 sm:divide-x sm:divide-y-0">
                <div class="flex items-center gap-3 py-3 sm:px-4 sm:py-0">
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-primary-700">
                        <x-ui.icon name="clock" class="size-5" />
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-ink-soft">Jam operasional</p>
                        <p class="text-sm font-bold text-ink">Weekday 09.00–17.45 &bull; Weekend 08.00–17.45</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 py-3 sm:px-4 sm:py-0">
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-primary-700">
                        <x-ui.icon name="map-pin" class="size-5" />
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-ink-soft">Lokasi taman</p>
                        <p class="text-sm font-bold text-ink">Kp Cisirung, Kec. Rumpin, Kab. Bogor 16350</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 py-3 sm:px-4 sm:py-0">
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-primary-700">
                        <x-ui.icon name="users" class="size-5" />
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-ink-soft">Rombongan sekolah</p>
                        <p class="text-sm font-bold text-ink">Minimal 20 orang peserta</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section Wahana (Baris teks + ikon bersih) --}}
    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 md:py-20 lg:px-8">
        <x-ui.section-heading
            title="Wahana dan fasilitas utama"
            description="Pilihan aktivitas luar ruangan untuk keluarga dan kunjungan edukasi sekolah."
        />

        <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['rainbow-slide.webp', 'ticket', 'Rainbow Slide', 'Seluncuran warna-warni untuk anak dan dewasa.'],
                ['mini-zoo.webp', 'users', 'Mini Zoo', 'Area interaksi satwa jinak yang aman dan edukatif.'],
                ['playground.jpg', 'sparkles', 'Playground', 'Taman bermain terbuka dengan fasilitas ramah anak.'],
                ['kuliner.webp', 'sun', 'Area Kuliner', 'Pilihan jajanan dan santapan keluarga di area taman.'],
            ] as [$image, $icon, $title, $description])
                <div class="flex flex-col overflow-hidden rounded-2xl border border-line bg-white shadow-sm transition duration-150 hover:border-primary-100">
                    <div class="h-44 w-full overflow-hidden bg-primary-50">
                        <img
                            src="{{ asset('images/' . $image) }}"
                            alt="{{ $title }}"
                            class="h-full w-full object-cover"
                            loading="lazy"
                        >
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <div class="flex items-center gap-3">
                            <div class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-primary-600">
                                <x-ui.icon :name="$icon" class="size-4" />
                            </div>
                            <h3 class="font-display text-lg font-bold text-ink">{{ $title }}</h3>
                        </div>
                        <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $description }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Section Tiket Masuk --}}
    <section id="tiket" class="scroll-mt-20 border-y border-line bg-primary-50 py-12 md:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <x-ui.section-heading
                title="Pilihan tiket masuk"
                description="Pesan tiket masuk reguler secara online untuk akses masuk lebih cepat tanpa antre."
            />

            @if ($tickets->isNotEmpty())
                <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($tickets as $ticket)
                        <article class="flex flex-col overflow-hidden rounded-2xl border border-line bg-white shadow-sm transition duration-150 hover:border-primary-100">
                            {{-- Bagian Atas Tiket (Stub primary-900 seperti E-Ticket) --}}
                            <div class="bg-primary-900 px-6 py-4 text-cream">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-sunny-400">
                                        <x-ui.icon name="ticket" class="size-4" />
                                        <span>Tiket masuk</span>
                                    </span>
                                    <span class="font-mono text-sm font-bold text-cream/80">THE NICE PARK</span>
                                </div>
                                <h3 class="mt-2 font-display text-lg font-bold text-white">{{ $ticket->name }}</h3>
                            </div>

                            {{-- Garis Sobekan Putus-Putus + Lubang Sobekan Samping --}}
                            <div class="relative flex flex-1 flex-col border-t-2 border-dashed border-line bg-white p-6">
                                <span class="pointer-events-none absolute -left-3 -top-3 size-6 rounded-full border border-line bg-primary-50" aria-hidden="true"></span>
                                <span class="pointer-events-none absolute -right-3 -top-3 size-6 rounded-full border border-line bg-primary-50" aria-hidden="true"></span>

                                <p class="line-clamp-2 text-sm leading-relaxed text-ink-soft">{{ $ticket->description }}</p>

                                <div class="mt-6 border-t border-line pt-4">
                                    <span class="text-sm text-ink-soft">Harga tiket</span>
                                    <div class="flex items-baseline gap-1">
                                        <span class="font-display text-2xl font-bold text-primary-700">Rp {{ number_format($ticket->price, 0, ',', '.') }}</span>
                                        <span class="text-sm text-ink-soft">/ orang</span>
                                    </div>
                                </div>

                                <div class="mt-auto pt-6">
                                    <x-ui.button :href="route('catalog.ticket', $ticket)" class="w-full">Lihat rincian</x-ui.button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-8">
                    <x-ui.empty-state title="Tiket belum tersedia" message="Daftar tiket bermain akan segera diperbarui. Silakan periksa kembali nanti." />
                </div>
            @endif
        </div>
    </section>

    {{-- Section Paket Sekolah --}}
    <section id="paket-sekolah" class="scroll-mt-20 mx-auto max-w-6xl px-4 py-12 sm:px-6 md:py-20 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <x-ui.section-heading
                title="Paket rombongan sekolah"
                description="Program kunjungan edukatif luar ruangan dengan harga khusus untuk rombongan sekolah."
            />
            <span class="inline-flex shrink-0 items-center gap-2 rounded-full border border-line bg-sunny-100 px-4 py-1.5 text-sm font-semibold text-ink">
                <x-ui.icon name="school" class="size-4 text-primary-900" />
                <span>Minimal 20 peserta</span>
            </span>
        </div>

        @if ($packages->isNotEmpty())
            <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($packages as $package)
                    <article class="flex flex-col overflow-hidden rounded-2xl border border-line bg-white shadow-sm transition duration-150 hover:border-primary-100">
                        {{-- Bagian Atas Tiket (Stub primary-900 seperti E-Ticket) --}}
                        <div class="bg-primary-900 px-6 py-4 text-cream">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-sunny-400">
                                    <x-ui.icon name="school" class="size-4" />
                                    <span>Paket sekolah</span>
                                </span>
                                <span class="rounded-full bg-sunny-100 px-2.5 py-0.5 text-xs font-bold text-ink">Min. {{ $package->min_participants }} anak</span>
                            </div>
                            <h3 class="mt-2 font-display text-lg font-bold text-white">{{ $package->name }}</h3>
                        </div>

                        {{-- Garis Sobekan Putus-Putus + Lubang Sobekan Samping --}}
                        <div class="relative flex flex-1 flex-col border-t-2 border-dashed border-line bg-white p-6">
                            <span class="pointer-events-none absolute -left-3 -top-3 size-6 rounded-full border border-line bg-cream" aria-hidden="true"></span>
                            <span class="pointer-events-none absolute -right-3 -top-3 size-6 rounded-full border border-line bg-cream" aria-hidden="true"></span>

                            <p class="line-clamp-2 text-sm leading-relaxed text-ink-soft">{{ $package->description }}</p>

                            <div class="mt-6 border-t border-line pt-4">
                                <span class="text-sm text-ink-soft">Biaya per peserta</span>
                                <div class="flex items-baseline gap-1">
                                    <span class="font-display text-2xl font-bold text-primary-700">Rp {{ number_format($package->price_per_participant, 0, ',', '.') }}</span>
                                    <span class="text-sm text-ink-soft">/ peserta</span>
                                </div>
                            </div>

                            <div class="mt-auto pt-6">
                                <x-ui.button :href="route('catalog.package', $package)" class="w-full">Pelajari paket</x-ui.button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="mt-8">
                <x-ui.empty-state title="Paket sekolah belum tersedia" message="Program paket rombongan sekolah saat ini sedang dalam persiapan." icon="school" />
            </div>
        @endif
    </section>

    {{-- Section Cara Memesan (Daftar langkah bernomor ringan) --}}
    <section class="border-t border-line bg-primary-50 py-12 md:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <x-ui.section-heading
                title="Cara memesan"
                description="Alur pemesanan tiket reguler maupun pengajuan kunjungan rombongan sekolah."
            />

            <div class="mt-8 grid grid-cols-1 gap-8 md:grid-cols-2">
                <div class="rounded-2xl border border-line bg-white p-6 shadow-sm">
                    <h3 class="flex items-center gap-2 font-display text-lg font-bold text-ink">
                        <x-ui.icon name="ticket" class="size-5 text-primary-600" />
                        <span>Pemesanan tiket umum</span>
                    </h3>
                    <ol class="mt-6 space-y-4">
                        <li class="flex items-start gap-3">
                            <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-primary-100 text-sm font-bold text-primary-900">1</span>
                            <div>
                                <p class="text-base font-bold text-ink">Pilih tiket dan tanggal</p>
                                <p class="text-sm leading-relaxed text-ink-soft">Tentukan jenis tiket, jumlah pengunjung, dan tanggal kedatangan Anda.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-primary-100 text-sm font-bold text-primary-900">2</span>
                            <div>
                                <p class="text-base font-bold text-ink">Bayar online</p>
                                <p class="text-sm leading-relaxed text-ink-soft">Selesaikan transaksi melalui metode pembayaran Midtrans.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-primary-100 text-sm font-bold text-primary-900">3</span>
                            <div>
                                <p class="text-base font-bold text-ink">Terima e-ticket</p>
                                <p class="text-sm leading-relaxed text-ink-soft">E-ticket langsung terbit dengan QR code untuk dipindai di pintu masuk.</p>
                            </div>
                        </li>
                    </ol>
                </div>

                <div class="rounded-2xl border border-line bg-white p-6 shadow-sm">
                    <h3 class="flex items-center gap-2 font-display text-lg font-bold text-ink">
                        <x-ui.icon name="school" class="size-5 text-primary-600" />
                        <span>Pengajuan paket sekolah</span>
                    </h3>
                    <ol class="mt-6 space-y-4">
                        <li class="flex items-start gap-3">
                            <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-sunny-100 text-sm font-bold text-ink">1</span>
                            <div>
                                <p class="text-base font-bold text-ink">Isi formulir rombongan</p>
                                <p class="text-sm leading-relaxed text-ink-soft">Kirimkan nama sekolah, kontak penanggung jawab, dan jumlah peserta.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-sunny-100 text-sm font-bold text-ink">2</span>
                            <div>
                                <p class="text-base font-bold text-ink">Konfirmasi admin</p>
                                <p class="text-sm leading-relaxed text-ink-soft">Admin memeriksa ketersediaan jadwal kunjungan rombongan Anda.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-sunny-100 text-sm font-bold text-ink">3</span>
                            <div>
                                <p class="text-base font-bold text-ink">Pelunasan dan e-ticket</p>
                                <p class="text-sm leading-relaxed text-ink-soft">Setelah disetujui, selesaikan pembayaran dan e-ticket rombongan terbit.</p>
                            </div>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
@endsection
