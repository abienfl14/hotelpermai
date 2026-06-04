@extends('layouts.template')

@section('content')

@php
$bannerBg = asset('template/image/banner_bg.jpg');
@endphp

<section class="banner_area" id="home">

    <div class="booking_table d_flex align-items-center">

        <div class="overlay bg-parallax"
            data-stellar-ratio="0.9"
            data-stellar-vertical-offset="0"
            data-background=""
            style="
                background-image:
                linear-gradient(rgba(7,20,40,.62), rgba(7,20,40,.62)),
                url('{{ $bannerBg }}');

                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
            ">
        </div>

        <div class="container">

            <div class="banner_content text-center">

                <h6 style="
                    letter-spacing:4px;
                    text-transform:uppercase;
                    color:#ffd369;
                    font-weight:700;
                ">
                    Luxury • Comfort • Modern Stay
                </h6>

                <h2 style="
                    font-size:68px;
                    font-weight:900;
                    color:white;
                    text-shadow:0 8px 25px rgba(0,0,0,.35);
                ">
                    Hotel Pamulang Permai
                </h2>

                <p style="
                    max-width:760px;
                    margin:20px auto;
                    line-height:1.9;
                    font-size:17px;
                    color:#f3f3f3;
                ">
                    Nikmati pengalaman menginap yang nyaman,
                    elegan, dan berkelas dengan fasilitas lengkap
                    serta pelayanan terbaik untuk perjalanan bisnis,
                    keluarga, maupun liburan Anda.
                </p>

                <a href="#types"
                    class="btn theme_btn button_hover"
                    style="
                        border-radius:50px;
                        padding:14px 36px;
                        background:linear-gradient(135deg,#1f4e79,#3b82c4);
                        border:none;
                        box-shadow:0 12px 28px rgba(31,78,121,.35);
                    ">
                    Lihat Kamar
                </a>

            </div>
        </div>
    </div>

    <div class="hotel_booking_area position">
        <div class="container">

            <div class="hotel_booking_table"
                style="
                border-radius:8px;
                background:rgba(255,255,255,.95);
                box-shadow:0 12px 30px rgba(0,0,0,.18);
                padding:20px;
                border-radius:0px;

            ">

                <div class="col-md-12 text-center">

                    <h2 style="
                        color:#102a43;
                        font-weight:800;
                        margin:0;
                    ">
                        Reservasi Mudah <br>
                        Menginap Lebih Nyaman
                    </h2>

                </div>
            </div>
        </div>
    </div>

</section>

<section class="accomodation_area section_gap" id="types">

    <div class="container">

        <div class="section_title text-center">

            <h2 class="title_color"
                style="
                    font-weight:900;
                    color:#102a43;
                ">
                Pilihan Tipe Kamar
            </h2>

            <p style="
                max-width:680px;
                margin:auto;
                line-height:1.8;
                color:#5b6875;
            ">
                Temukan kamar terbaik sesuai kebutuhan Anda
                dengan desain modern, fasilitas lengkap,
                dan harga yang nyaman di kantong.
            </p>

        </div>

        <div class="row mb_30">

            @foreach ($roomTypes as $item)

            <div class="col-lg-4 col-sm-6 mb-4">

                <div class="accomodation_item text-center"
                    style="
                            background:linear-gradient(180deg,#ffffff,#f4f8fb);
                            border-radius:28px;
                            overflow:hidden;
                            box-shadow:0 18px 45px rgba(16,42,67,.16);
                            padding-bottom:28px;
                            border:1px solid rgba(31,78,121,.12);
                            transition:.3s;
                        ">

                    <div class="hotel_img">

                        <a href="{{ route('detail.room', $item->id) }}">

                            <img src="{{ asset('images/tipekamar/'.$item->foto) }}"
                                style="
                                        width:100%;
                                        height:250px;
                                        object-fit:cover;
                                    "
                                alt="{{ $item->name }}">

                        </a>

                        <a href="{{ route('detail.room', $item->id) }}"
                            style="
        width:170px;
        height:48px;

        margin:auto;
        margin-top:-24px;

        display:flex;
        align-items:center;
        justify-content:center;

        border-radius:50px;

        background:linear-gradient(135deg,#1f4e79,#3b82c4);

        color:#fff;

        font-weight:700;
        font-size:14px;
        letter-spacing:.3px;
        text-transform:uppercase;

        box-shadow:0 8px 20px rgba(31,78,121,.28);

        position:relative;
        z-index:10;

        padding:0;
        line-height:1;

        border:none;
        text-decoration:none;
    ">
                            Detail Kamar
                        </a>

                    </div>

                    <a href="{{ route('detail.room', $item->id) }}">

                        <h4 class="sec_h4"
                            style="
                                    margin-top:28px;
                                    font-weight:800;
                                    color:#102a43;
                                ">
                            {{ $item->name }}
                        </h4>

                    </a>

                    <h5 style="
                            color:#0f766e;
                            font-weight:900;
                            font-size:24px;
                        ">
                        @currency($item->price)
                        <small style="font-size:14px;">/malam</small>
                    </h5>

                    <p>

                        <span style="
                                display:inline-block;
                                padding:8px 18px;
                                border-radius:50px;
                                background:#e0f2fe;
                                color:#075985;
                                font-weight:700;
                            ">
                            Kamar Tersedia :
                            {{ $item->getTotalRooms->count() }}
                        </span>

                    </p>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>

<section class="facilities_area section_gap" id="facilities"
    style="
        position:relative;
        background:linear-gradient(135deg,#0f172a,#1e3a5f);
        overflow:hidden;
    ">

    <div class="overlay bg-parallax"
        data-stellar-ratio="0.8"
        data-stellar-vertical-offset="0"
        data-background=""
        style="
            background:radial-gradient(circle at top left, rgba(56,189,248,.25), transparent 35%),
                       radial-gradient(circle at bottom right, rgba(245,176,65,.22), transparent 35%);
            opacity:1;
        ">
    </div>

    <div class="container" style="position:relative; z-index:2;">

        <div class="section_title text-center">

            <span style="
                display:inline-block;
                padding:8px 18px;
                border-radius:50px;
                background:rgba(255,255,255,.12);
                color:#ffd369;
                font-weight:800;
                margin-bottom:14px;
            ">
                Premium Facilities
            </span>

            <h2 class="title_w" style="font-weight:900; color:white;">
                Fasilitas Hotel
            </h2>

            <p style="
                color:#cbd5e1;
                max-width:720px;
                margin:auto;
                line-height:1.9;
                font-size:15px;
            ">
                Kami menyediakan berbagai fasilitas pilihan untuk menunjang kenyamanan,
                keamanan, dan pengalaman menginap yang lebih menyenangkan bagi setiap tamu.
            </p>

        </div>

        <div class="row mb_30 mt-4">

            @foreach ($hotelFacilities as $item)

                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="facilities_item"
                        style="
                            min-height:270px;
                            border-radius:28px;
                            background:rgba(255,255,255,.96);
                            padding:34px 30px;
                            box-shadow:0 18px 45px rgba(0,0,0,.22);
                            border:1px solid rgba(255,255,255,.35);
                            position:relative;
                            overflow:hidden;
                        ">

                        <div style="
                            position:absolute;
                            top:-45px;
                            right:-45px;
                            width:135px;
                            height:135px;
                            border-radius:50%;
                            background:rgba(56,189,248,.14);
                        "></div>

                        <div style="
                            width:62px;
                            height:62px;
                            border-radius:20px;
                            background:linear-gradient(135deg,#1f4e79,#3b82c4);
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            color:white;
                            font-size:25px;
                            margin-bottom:22px;
                            box-shadow:0 10px 22px rgba(31,78,121,.28);
                        ">
                            <i class="lnr lnr-star-empty"></i>
                        </div>

                        <h4 class="sec_h4"
                            style="
                                font-weight:900;
                                color:#102a43;
                                margin-bottom:12px;
                                position:relative;
                                z-index:2;
                            ">
                            {{ $item->facility_name }}
                        </h4>

                        <p style="
                            color:#64748b;
                            line-height:1.9;
                            margin-bottom:16px;
                            position:relative;
                            z-index:2;
                        ">
                            {{ $item->detail }}
                        </p>

                        <div style="
                            display:inline-block;
                            padding:7px 15px;
                            border-radius:50px;
                            background:#e0f2fe;
                            color:#075985;
                            font-size:13px;
                            font-weight:800;
                            position:relative;
                            z-index:2;
                        ">
                            Tersedia untuk tamu hotel
                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>

<section class="about_history_area section_gap" id="about"
    style="
        background:#eef3f9;
        padding-top:90px;
        padding-bottom:90px;
    ">

    <div class="container">

        <div class="row align-items-center">

            {{-- IMAGE --}}
            <div class="col-lg-6 mb-4 mb-lg-0">

                <div style="
                    position:relative;
                    border-radius:32px;
                    overflow:hidden;
                    box-shadow:0 22px 55px rgba(15,23,42,.18);
                ">

                    <img class="img-fluid"
                        style="
                            width:100%;
                            height:430px;
                            object-fit:cover;
                        "
                        src="{{ asset('template/image/about_bg.jpg') }}"
                        alt="Hotel Pamulang Permai">

                    <div style="
                        position:absolute;
                        left:25px;
                        bottom:25px;
                        background:rgba(255,255,255,.94);
                        padding:18px 24px;
                        border-radius:22px;
                        box-shadow:0 12px 30px rgba(0,0,0,.16);
                    ">

                        <h4 style="
                            margin:0;
                            color:#102a43;
                            font-weight:900;
                        ">
                            24/7
                        </h4>

                        <small style="
                            color:#64748b;
                            font-weight:700;
                        ">
                            Layanan Tamu
                        </small>

                    </div>

                </div>

            </div>

            {{-- CONTENT --}}
            <div class="col-lg-6">

                <div class="about_content"
                    style="
                        padding-left:20px;
                    ">

                    <span style="
                        display:inline-block;
                        padding:8px 18px;
                        border-radius:50px;
                        background:#e0f2fe;
                        color:#075985;
                        font-weight:800;
                        margin-bottom:18px;
                    ">
                        About Hotel
                    </span>

                    <h2 class="title title_color"
                        style="
                            font-weight:900;
                            color:#102a43;
                            line-height:1.3;
                            margin-bottom:22px;
                        ">
                        Menginap Nyaman dengan Suasana Modern dan Tenang
                    </h2>

                    <p style="
                        line-height:2;
                        color:#475569;
                        font-size:15px;
                        margin-bottom:24px;
                    ">
                        Hotel Pamulang Permai hadir sebagai pilihan penginapan
                        yang nyaman, bersih, dan modern. Kami mengutamakan
                        kenyamanan tamu melalui pelayanan ramah, fasilitas lengkap,
                        serta suasana hotel yang tenang untuk perjalanan keluarga,
                        bisnis, maupun liburan singkat.
                    </p>

                    <div class="row mb-4">

                        <div class="col-md-6 mb-3">

                            <div style="
                                background:white;
                                border-radius:22px;
                                padding:22px;
                                box-shadow:0 12px 30px rgba(15,23,42,.08);
                                border-left:5px solid #1f4e79;
                            ">

                                <h5 style="
                                    color:#102a43;
                                    font-weight:900;
                                    margin-bottom:8px;
                                ">
                                    Kamar Nyaman
                                </h5>

                                <p style="
                                    margin:0;
                                    color:#64748b;
                                    line-height:1.7;
                                ">
                                    Ruangan bersih dengan desain modern.
                                </p>

                            </div>

                        </div>

                        <div class="col-md-6 mb-3">

                            <div style="
                                background:white;
                                border-radius:22px;
                                padding:22px;
                                box-shadow:0 12px 30px rgba(15,23,42,.08);
                                border-left:5px solid #0f766e;
                            ">

                                <h5 style="
                                    color:#102a43;
                                    font-weight:900;
                                    margin-bottom:8px;
                                ">
                                    Pelayanan Ramah
                                </h5>

                                <p style="
                                    margin:0;
                                    color:#64748b;
                                    line-height:1.7;
                                ">
                                    Staff siap membantu kebutuhan tamu.
                                </p>

                            </div>

                        </div>

                    </div>

                    <a href="#types"
                        style="
                            display:inline-flex;
                            align-items:center;
                            justify-content:center;
                            height:48px;
                            padding:0 30px;
                            border-radius:50px;
                            background:linear-gradient(135deg,#1f4e79,#3b82c4);
                            color:white;
                            font-weight:800;
                            text-decoration:none;
                            box-shadow:0 10px 24px rgba(31,78,121,.25);
                        ">
                        Pesan Sekarang
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection