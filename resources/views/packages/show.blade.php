@extends('layouts.app')

@section('title', $package->name)

@section('content')

<section class="section" style="padding-top: 36px">
    <div class="container">

        <div style="margin-bottom: 20px">
            <a href="{{ route('packages.index') }}" class="btn btn-sm btn-outline">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Paket
            </a>
        </div>

        <div class="grid grid-2" style="align-items: start; gap: 40px">

            {{-- GAMBAR PAKET --}}
            <div>
                <div class="card" style="
                    height: 340px;
                    border-radius: var(--radius-lg);
                    box-shadow: var(--shadow-md);
                    overflow: hidden;
                    position: relative;
                    padding: 0;
                ">
                    @php
                        // Sesuaikan slug paket dan nama file gambar di folder public/images/
                        $pkgImage = match($package->slug) {
                            'paket-ziarah-wali-songo-3-hari' => 'paket-ziarah.jpeg',
                            'paket-ziarah-demak-kudus'       => 'hero-menara-kudus-opt.jpg',
                            default                          => 'paket-ziarah.jpeg',
                        };
                    @endphp

                    <img 
                    src="{{ $package->image ? asset('storage/' . $package->image) : asset('images/paket-ziarah.jpeg') }}" 
                    alt="{{ $package->name }}" 
                    style="width: 100%; height: 100%; object-fit: cover; display: block;"
                    >

                    {{-- Overlay Gradasi --}}
                    <div style="
                        position: absolute;
                        bottom: 0;
                        left: 0;
                        width: 100%;
                        height: 50%;
                        background: linear-gradient(to top, rgba(11, 36, 24, 0.9), transparent);
                        display: flex;
                        align-items: flex-end;
                        padding: 20px;
                    ">
                        {{-- Tulisan di Atas Gambar --}}
                        <div>
                            <span style="
                                font-size: 13px;
                                color: var(--gold-200);
                                letter-spacing: 1px;
                                text-transform: uppercase;
                                font-weight: 600;
                                display: block;
                                margin-bottom: 4px;
                            ">
                                Paket Perjalanan
                            </span>
                            <span style="
                                font-size: 20px;
                                color: var(--white);
                                font-family: var(--font-serif);
                                line-height: 1.2;
                            ">
                                {{ $package->name }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- INFORMASI PAKET --}}
            <div>

                <span class="badge badge-gold" style="margin-bottom: 12px">
                    Paket Perjalanan Ziarah
                </span>

                <h1 style="
                    font-family: var(--font-serif);
                    font-size: 32px;
                    color: var(--green-900);
                    margin-bottom: 8px;
                    line-height: 1.25;
                ">
                    {{ $package->name }}
                </h1>

                {{-- RUTE / ITINERARY PERJALANAN --}}
                @if($package->itinerary)
                    <p style="
                        color: var(--ink-500);
                        font-size: 15px;
                        display: flex;
                        align-items: flex-start;
                        gap: 8px;
                        margin-bottom: 12px;
                    ">
                        <i class="bi bi-signpost-split" style="color: var(--gold-500); margin-top: 3px; flex-shrink: 0;"></i>
                        <span>
                            <strong style="color: var(--green-900)">Rute Perjalanan:</strong>
                            <span style="white-space: pre-line;">{{ trim($package->itinerary) }}</span>
                        </span>
                    </p>
                @endif

                {{-- DURASI --}}
                <p style="
                    color: var(--ink-500);
                    font-size: 15px;
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    margin-bottom: 16px;
                ">
                    <i class="bi bi-clock-history" style="color: var(--gold-500)"></i>
                    <span>Durasi: {{ $package->duration }}</span>
                </p>

                {{-- HARGA --}}
                @if($package->price)
                    <div style="
                        background-color: var(--cream-100);
                        border: 1px solid var(--border-light);
                        padding: 14px 20px;
                        border-radius: var(--radius-md);
                        margin-bottom: 24px;
                        display: inline-block;
                    ">
                        <span style="font-size: 13px; color: var(--ink-500); display: block">
                            Estimasi Biaya Mulai:
                        </span>

                        <span style="
                            font-size: 26px;
                            font-weight: 800;
                            color: var(--green-900);
                            font-family: var(--font-sans);
                        ">
                            Rp {{ number_format($package->price, 0, ',', '.') }}
                        </span>

                        <span style="font-size: 13px; color: var(--ink-400)">
                            / orang
                        </span>
                    </div>
                @endif

                {{-- DESKRIPSI --}}
                <div style="
                    border-top: 1px solid var(--border-light);
                    padding-top: 20px;
                    margin-bottom: 24px;
                ">
                    <h3 style="font-size: 20px; margin-bottom: 10px">
                        Gambaran Perjalanan
                    </h3>

                    <p style="color: var(--ink-700); line-height: 1.75; font-size: 16px">
                        {{ $package->description }}
                    </p>
                </div>

                {{-- FASILITAS --}}
                @if($package->facilities)
                    <div style="
                        border-top: 1px solid var(--border-light);
                        padding-top: 20px;
                        margin-bottom: 24px;
                    ">
                        <h3 style="font-size: 20px; margin-bottom: 10px">
                            <i class="bi bi-check-circle" style="color: var(--green-600)"></i>
                            Fasilitas Termasuk
                        </h3>

                        <p style="
                            color: var(--ink-700);
                            line-height: 1.75;
                            font-size: 15px;
                            white-space: pre-line;
                        ">{{ $package->facilities }}</p>
                    </div>
                @endif

                {{-- TIDAK TERMASUK --}}
                @if($package->exclusions)
                    <div style="
                        border-top: 1px solid var(--border-light);
                        padding-top: 20px;
                        margin-bottom: 24px;
                    ">
                        <h3 style="font-size: 20px; margin-bottom: 10px">
                            <i class="bi bi-x-circle" style="color: #b91c1c"></i>
                            Tidak Termasuk
                        </h3>

                        <p style="
                            color: var(--ink-500);
                            line-height: 1.75;
                            font-size: 15px;
                            white-space: pre-line;
                        ">{{ $package->exclusions }}</p>
                    </div>
                @endif

                {{-- DESTINASI YANG DIKUNJUNGI --}}
                @if($package->destinations->count())
                    <div style="
                        border-top: 1px solid var(--border-light);
                        padding-top: 20px;
                        margin-bottom: 24px;
                    ">
                        <h3 style="font-size: 20px; margin-bottom: 12px">
                            <i class="bi bi-geo-alt" style="color: var(--gold-500)"></i>
                            Destinasi yang Dikunjungi
                        </h3>

                        <div style="display: flex; flex-wrap: wrap; gap: 8px">
                            @foreach($package->destinations as $d)
                                <a
                                    href="{{ route('destinations.show', ['slug' => $d->slug]) }}"
                                    style="
                                        display: inline-block;
                                        padding: 8px 14px;
                                        border: 1px solid var(--border-light);
                                        border-radius: 20px;
                                        background: var(--cream-100);
                                        color: var(--green-900);
                                        font-size: 13.5px;
                                        text-decoration: none;
                                        cursor: pointer;
                                        transition: all 0.2s ease;
                                    "
                                >
                                    <i class="bi bi-pin-map-fill" style="color: var(--gold-500)"></i>
                                    {{ $d->name }} ({{ $d->city }})
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- WHATSAPP --}}
                <div class="whatsapp-box" style="padding: 28px; text-align: left">
                    <h3 style="font-size: 20px; margin-bottom: 8px">
                        Booking & Konsultasi Rombongan
                    </h3>

                    <p style="
                        font-size: 14.5px;
                        margin-bottom: 18px;
                        color: rgba(255,255,255,0.9);
                    ">
                        Hubungi admin untuk ketersediaan jadwal ziarah,
                        penyesuaian rute, atau penawaran rombongan jamaah.
                    </p>

                    <a
                        href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Halo Admin Nusa Religi, saya tertarik dengan: '.$package->name) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-wa"
                    >
                        <i class="bi bi-whatsapp"></i>
                        Pesan via WhatsApp
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection