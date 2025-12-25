@extends('layouts.header')
@section('title', 'Mulai Donasi')

@section('content')
 @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>✅</strong> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
 @endif
    <div class="container">
        <div class="row">
            @foreach ($campaigns as $c)
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4 mt-4">
                    <div class="card h-100" id="animated-card-{{ $c->id }}">
                        <img class="card-img-top"
                             src="{{ $c->thumbnail ? '/images/campaigns/' . $c->thumbnail : '/images/index/header-2.png' }}"
                             alt="Card image cap" />
                        <div class="card-body d-flex flex-column">
                            {{-- PARAGRAF 1 --}}
                            <h5 class="card-title">{{ $c->judul }}</h5>

                            @php
                                // Hitung total orang yang donasi untuk campaign ini (SEMUA STATUS)
                                $totalOrang = \App\Models\Donasi::where('campaign_id', $c->id)
                                                // ->where('status', 'success') // HAPUS BARIS INI
                                                ->distinct('donatur_id')
                                                ->count('donatur_id');

                                // Hitung total uang terkumpul untuk campaign ini (SEMUA STATUS)
                                $totalTerkumpul = \App\Models\Donasi::where('campaign_id', $c->id)
                                                    // ->where('status', 'success') // HAPUS BARIS INI
                                                    ->sum('jumlah');
                            @endphp

                            <p class="card-text" id="total-donatur">
                                <i class="fa-regular fa-circle-check"></i>{{ $totalOrang }} Orang Telah Berdonasi
                            </p>

                            {{-- PARAGRAF 2 --}}
                            <p class="card-text" id="total-kumpul">Rp {{ number_format($totalTerkumpul, 0, ',', '.') }}</p>
                            {{-- PARAGRAF 3 --}}
                            <p class="card-text" id="total-jumlah">
                                Terkumpul dari <strong>Rp {{ number_format($c->target_donasi, 0, ',', '.') }}</strong>
                            </p>

                            <div class="progress">
                                @php
                                    $persentase = $c->target_donasi > 0 ? ($totalTerkumpul / $c->target_donasi) * 100 : 0;
                                @endphp

                                <div class="progress-bar" role="progressbar" style="width: {{ min($persentase, 100) }}%;"
                                    aria-valuenow="{{ $persentase }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>

                            {{-- TOMBOL DONASI --}}
                            <div class="mt-auto text-center">
                                <a href="/pembayaran?campaign_id={{ $c->id }}">
                                    <button class="pushable">
                                        <span class="shadow"></span>
                                        <span class="edge"></span>
                                        <span class="front">Mulai Donasi</span>
                                    </button>
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <style>
        /* ANIMASI */
        [id^="animated-card"] {
            animation: scrollUp 1s ease-in-out forwards;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.096), 0 6px 30px rgba(0, 0, 0, 0.096);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        [id^="animated-card"]:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.15), 0 10px 40px rgba(0, 0, 0, 0.15);
        }

        @keyframes scrollUp {
            0% {
                transform: translateY(10px);
                opacity: 0;
            }

            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .fa-circle-check {
            font-size: 0.9em;
            margin-right: 0.4em;
        }

        .card-title {
            font-weight: bold;
            font-size: 20px;
            margin-bottom: 0.5rem;
            min-height: 50px;
        }

        #total-donatur {
            margin-bottom: 20px;
            font-size: 14px;
        }

        #total-kumpul {
            font-size: 18px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 0.3rem;
        }

        #total-jumlah {
            font-size: 14px;
            margin-bottom: 1rem;
        }

        #total-jumlah strong {
            font-weight: 600;
        }

        .progress {
            margin-top: 1rem;
            margin-bottom: 1rem;
            border-radius: 20px;
            height: 5px;
        }

        .progress-bar {
            border-radius: 20px;
            animation: animateProgressBar 2s ease-out;
            background: -webkit-linear-gradient(left, #4df3ff 0%, #007bff 100%);
        }

        @keyframes animateProgressBar {
            from {
                width: 0%;
            }
        }

        .pushable {
            margin-top: 0.5rem;
            position: relative;
            background: transparent;
            padding: 0px;
            border: none;
            cursor: pointer;
            outline-offset: 4px;
            outline-color: deeppink;
            transition: filter 250ms;
            -webkit-tap-highlight-color: rgba(0, 0, 0, 0);
        }

        .edge {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            border-radius: 12px;
            background: #073abb;
        }

        .front {
            display: block;
            position: relative;
            border-radius: 12px;
            background: #007bff;
            padding: 10px 28px;
            color: white;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, Cantarell, "Open Sans", "Helvetica Neue", sans-serif;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-size: 0.9rem;
            transform: translateY(-4px);
            transition: transform 600ms cubic-bezier(0.3, 0.7, 0.4, 1);
        }

        .pushable:hover {
            filter: brightness(110%);
        }

        .pushable:hover .front {
            transform: translateY(-6px);
            transition: transform 250ms cubic-bezier(0.3, 0.7, 0.4, 1.5);
        }

        .pushable:active .front {
            transform: translateY(-2px);
            transition: transform 34ms;
        }

        .pushable:hover .shadow {
            transform: translateY(4px);
            transition: transform 250ms cubic-bezier(0.3, 0.7, 0.4, 1.5);
        }

        .pushable:active .shadow {
            transform: translateY(1px);
            transition: transform 34ms;
        }

        .pushable:focus:not(:focus-visible) {
            outline: none;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .card-title {
                font-size: 18px;
                min-height: auto;
            }
        }
    </style>
@endsection
