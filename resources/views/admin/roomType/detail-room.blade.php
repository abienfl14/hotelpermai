@extends('layouts.template')

@section('content')

<section class="accomodation_area section_gap"
    style="
        background:#eef3f9;
        padding-top:120px;
        padding-bottom:80px;
    ">

    <div class="container">

        <div class="row align-items-start">

            {{-- IMAGE ROOM --}}
            <div class="col-lg-6 mb-4">

                <div style="
                    border-radius:28px;
                    overflow:hidden;
                    box-shadow:0 20px 50px rgba(15,23,42,.18);
                    background:white;
                ">

                    <img src="{{ asset('images/kamar/' . $data->foto) }}"
                        class="img-fluid"
                        style="
                            width:100%;
                            height:460px;
                            object-fit:cover;
                        "
                        alt="{{ $data->name }}">

                </div>

            </div>

            {{-- DETAIL + BOOKING --}}
            <div class="col-lg-6">

                {{-- DETAIL CARD --}}
                <div class="card border-0 mb-4"
                    style="
                        border-radius:28px;
                        overflow:hidden;
                        box-shadow:0 18px 45px rgba(15,23,42,.12);
                    ">

                    <div class="card-header border-0"
                        style="
                            background:linear-gradient(135deg,#102a43,#1f4e79);
                            padding:22px 28px;
                        ">

                        <h4 class="text-white mb-0 font-weight-bold">
                            Detail Kamar
                        </h4>

                    </div>

                    <div class="card-body"
                        style="
                            padding:30px;
                            background:white;
                        ">

                        <h3 style="
                            font-weight:900;
                            color:#102a43;
                            margin-bottom:16px;
                        ">
                            {{ $data->name }}
                        </h3>

                        <div style="
                            display:inline-block;
                            padding:8px 18px;
                            border-radius:50px;
                            background:#e0f2fe;
                            color:#075985;
                            font-weight:800;
                            margin-bottom:22px;
                        ">
                            Kamar tersedia: {{ $jumlahTersedia }}
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <div style="
                                    background:#f8fafc;
                                    border-radius:18px;
                                    padding:18px;
                                    height:100%;
                                ">
                                    <small style="color:#64748b; font-weight:700;">
                                        Fasilitas Kamar
                                    </small>

                                    <p style="
                                        margin:8px 0 0;
                                        color:#102a43;
                                        font-weight:700;
                                    ">
                                        {{ $data->facilities }}
                                    </p>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div style="
                                    background:#f8fafc;
                                    border-radius:18px;
                                    padding:18px;
                                    height:100%;
                                ">
                                    <small style="color:#64748b; font-weight:700;">
                                        Kapasitas Kasur
                                    </small>

                                    <p style="
                                        margin:8px 0 0;
                                        color:#102a43;
                                        font-weight:700;
                                    ">
                                        2 Orang
                                    </p>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div style="
                                    background:#f8fafc;
                                    border-radius:18px;
                                    padding:18px;
                                    height:100%;
                                ">
                                    <small style="color:#64748b; font-weight:700;">
                                        Harga Permalam
                                    </small>

                                    <p style="
                                        margin:8px 0 0;
                                        color:#0f766e;
                                        font-weight:900;
                                        font-size:22px;
                                    ">
                                        @currency($data->price)
                                    </p>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div style="
                                    background:#f8fafc;
                                    border-radius:18px;
                                    padding:18px;
                                    height:100%;
                                ">
                                    <small style="color:#64748b; font-weight:700;">
                                        Status
                                    </small>

                                    @if ($jumlahTersedia == 0)

                                    <p style="
                                            margin:8px 0 0;
                                            color:#dc2626;
                                            font-weight:900;
                                        ">
                                        Full Booked
                                    </p>

                                    @else

                                    <p style="
                                            margin:8px 0 0;
                                            color:#16a34a;
                                            font-weight:900;
                                        ">
                                        Available
                                    </p>

                                    @endif
                                    {{ $jumlahTersedia == 0 ? 'Full Booked' : 'Available' }}
                                    </p>
                                </div>
                            </div>

                        </div>

                        <div style="
                            margin-top:10px;
                            padding:22px;
                            background:#f8fafc;
                            border-radius:20px;
                            border-left:5px solid #1f4e79;
                        ">

                            <h6 style="
                                color:#102a43;
                                font-weight:800;
                                margin-bottom:10px;
                            ">
                                Keterangan Tipe Kamar
                            </h6>

                            <p style="
                                color:#475569;
                                line-height:1.9;
                                margin:0;
                            ">
                                {{ $data->information }}
                            </p>

                        </div>

                    </div>

                </div>

                {{-- BOOKING CARD --}}
                <div class="card border-0"
                    style="
                        border-radius:28px;
                        overflow:hidden;
                        box-shadow:0 18px 45px rgba(15,23,42,.12);
                    ">

                    <div class="card-header border-0"
                        style="
                            background:linear-gradient(135deg,#0f766e,#14b8a6);
                            padding:22px 28px;
                        ">

                        <h4 class="text-white mb-0 font-weight-bold">
                            Form Booking
                        </h4>

                    </div>

                    <div class="card-body"
                        style="
                            padding:30px;
                            background:white;
                        ">

                        @auth

                        @if ($jumlahTersedia == 0)

                        <div class="alert alert-danger border-0"
                            style="
                                        border-radius:18px;
                                        font-weight:700;
                                    ">
                            Maaf, kamar ini sedang full booked.
                        </div>

                        @else

                        <form action="{{ route('customer.book.now') }}" method="post">

                            @csrf

                            <input type="hidden"
                                name="type_id"
                                value="{{ $data->id }}">

                            <input type="hidden"
                                name="stok"
                                value="{{ $jumlahTersedia }}">

                            <div class="form-group">

                                <label style="font-weight:800; color:#102a43;">
                                    Jumlah Pesanan
                                </label>

                                <input type="number"
                                    class="form-control"
                                    style="
                                                height:48px;
                                                border-radius:14px;
                                                border:1px solid #d8e2ef;
                                            "
                                    value="1"
                                    min="1"
                                    max="{{ $jumlahTersedia }}"
                                    required
                                    name="jumlah"
                                    id="jumlah">

                            </div>

                            <div class="form-group">

                                <label style="font-weight:800; color:#102a43;">
                                    Check In
                                </label>

                                <input type="date"
                                    min="<?= date('Y-m-d'); ?>"
                                    class="form-control"
                                    style="
                                                height:48px;
                                                border-radius:14px;
                                                border:1px solid #d8e2ef;
                                            "
                                    value="{{ old('check_in') }}"
                                    onchange="checkout()"
                                    required
                                    name="check_in"
                                    id="check_in">

                            </div>

                            <div class="form-group">

                                <label style="font-weight:800; color:#102a43;">
                                    Check Out
                                </label>

                                <input type="date"
                                    disabled
                                    min="<?= date('Y-m-d', strtotime('+1 day')); ?>"
                                    class="form-control"
                                    style="
                                                height:48px;
                                                border-radius:14px;
                                                border:1px solid #d8e2ef;
                                            "
                                    value="{{ old('check_out') }}"
                                    required
                                    name="check_out"
                                    id="check_out">

                            </div>

                            <button type="submit"
                                class="btn btn-block text-white"
                                style="
                                            height:50px;
                                            border-radius:16px;
                                            background:linear-gradient(135deg,#1f4e79,#3b82c4);
                                            border:none;
                                            font-weight:800;
                                            box-shadow:0 10px 25px rgba(31,78,121,.28);
                                            margin-top:20px;
                                        ">

                                Book Now

                            </button>

                        </form>

                        @endif

                        @else

                        <div class="text-center">

                            <p style="
                                    color:#64748b;
                                    font-weight:600;
                                    margin-bottom:18px;
                                ">
                                Silakan login terlebih dahulu untuk melakukan booking kamar.
                            </p>

                            <a href="{{ route('login') }}"
                                class="btn text-white"
                                style="
                                        border-radius:50px;
                                        padding:12px 32px;
                                        background:linear-gradient(135deg,#f59e0b,#f97316);
                                        border:none;
                                        font-weight:800;
                                        box-shadow:0 10px 25px rgba(249,115,22,.25);
                                    ">
                                Login First
                            </a>

                        </div>

                        @endauth

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection

@section('script')

<script>
    function checkout() {
        var checkin = new Date($('#check_in').val());

        var dd = checkin.getDate() + 1;
        var mm = checkin.getMonth() + 1;
        var yyyy = checkin.getFullYear();

        var lastDayOfMonth = new Date(yyyy, mm, 0);

        if (dd < 10) {
            dd = '0' + dd;
        }

        if (dd > lastDayOfMonth.getDate()) {
            dd = '01';
            mm += 1;
        }

        if (mm < 10) {
            mm = '0' + mm;
        }

        today = yyyy + '-' + mm + '-' + dd;

        document.getElementById("check_out").setAttribute("min", today);
        document.getElementById("check_out").removeAttribute("disabled");
    }
</script>

@endsection