@extends('layouts.template')

@section('content')

<section class="accomodation_area section_gap"
    style="
        background:#eef3f9;
        padding-top:120px;
        padding-bottom:80px;
    ">

    <div class="container">

        {{-- HEADER --}}
        <div class="text-center mb-5">

            <span style="
                display:inline-block;
                padding:8px 18px;
                border-radius:50px;
                background:#e0f2fe;
                color:#075985;
                font-weight:800;
                margin-bottom:14px;
            ">
                My Reservation
            </span>

            <h2 style="
                font-weight:900;
                color:#102a43;
                margin-bottom:10px;
            ">
                Daftar Transaksi
            </h2>

            <p style="
                color:#64748b;
                max-width:680px;
                margin:auto;
                line-height:1.8;
            ">
                Pantau status reservasi kamar, lakukan pembayaran,
                upload bukti pembayaran, dan cetak bukti transaksi Anda.
            </p>

        </div>

        {{-- CARD TABLE --}}
        <div class="card border-0"
            style="
                border-radius:28px;
                overflow:hidden;
                box-shadow:0 18px 45px rgba(15,23,42,.12);
            ">

            <div class="card-header border-0"
                style="
                    background:linear-gradient(135deg,#102a43,#1f4e79);
                    padding:24px 30px;
                ">

                <div class="d-flex justify-content-between align-items-center flex-wrap">

                    <h4 class="text-white font-weight-bold mb-0">
                        Riwayat Reservasi
                    </h4>

                    <a href="{{ route('landing') }}"
                        class="btn text-white mt-2 mt-md-0"
                        style="
                            border-radius:50px;
                            background:rgba(255,255,255,.16);
                            padding:9px 22px;
                            font-weight:700;
                            border:1px solid rgba(255,255,255,.25);
                        ">
                        Back To Home
                    </a>

                </div>

            </div>

            <div class="card-body"
                style="
                    background:white;
                    padding:0;
                ">

                <div class="table-responsive">

                    <table class="table table-hover mb-0">

                        <thead style="
                            background:#f8fafc;
                            color:#102a43;
                        ">

                            <tr class="text-center">
                                <th>Type Kamar</th>
                                <th>Nomor Kamar</th>
                                <th>Jumlah</th>
                                <th>Harga/Malam</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>

                        </thead>

                        <tbody>

                        @if ($datas == '[]')

                            <tr class="text-center">
                                <td colspan="7"
                                    style="
                                        padding:45px;
                                        color:#64748b;
                                        font-weight:700;
                                    ">
                                    Tidak ada transaksi
                                </td>
                            </tr>

                        @else

                            @foreach ($datas as $item)

                                @php
                                    $roomIds = explode(', ', $item->room_id);

                                    $firstRoom = \App\Models\Room::whereIn(
                                        'id',
                                        $roomIds
                                    )->first();

                                    $payment = \App\Models\Payment::where(
                                        'transaction_id',
                                        $item->id
                                    )->first();

                                    $roomTypeName = optional(optional($firstRoom)->roomType)->name ?? '-';

                                    $roomPrice = optional(optional($firstRoom)->roomType)->price ?? 0;

                                    $paymentPrice = optional($payment)->price ?? 0;
                                @endphp

                                <tr class="text-center">

                                    {{-- TYPE KAMAR --}}
                                    <td style="vertical-align:middle;">

                                        <span style="
                                            display:inline-block;
                                            padding:7px 16px;
                                            border-radius:50px;
                                            background:#e0f2fe;
                                            color:#075985;
                                            font-weight:800;
                                        ">
                                            {{ $roomTypeName }}
                                        </span>

                                    </td>

                                    {{-- NOMOR KAMAR --}}
                                    <td style="
                                        vertical-align:middle;
                                        font-weight:700;
                                        color:#334155;
                                    ">
                                        {{ $item->room_id ?? '-' }}
                                    </td>

                                    {{-- JUMLAH --}}
                                    <td style="
                                        vertical-align:middle;
                                        font-weight:800;
                                        color:#102a43;
                                    ">
                                        {{ $item->many_room }}
                                    </td>

                                    {{-- HARGA --}}
                                    <td style="
                                        vertical-align:middle;
                                        color:#0f766e;
                                        font-weight:900;
                                    ">
                                        @currency($roomPrice)
                                    </td>

                                    {{-- TOTAL --}}
                                    <td style="
                                        vertical-align:middle;
                                        color:#1f4e79;
                                        font-weight:900;
                                    ">
                                        @currency($paymentPrice)
                                    </td>

                                    {{-- STATUS --}}
                                    <td style="vertical-align:middle;">

                                        @if ($item->status == 'canceled')

                                            <span style="
                                                padding:7px 14px;
                                                border-radius:50px;
                                                background:#fee2e2;
                                                color:#b91c1c;
                                                font-weight:800;
                                            ">
                                                Canceled
                                            </span>

                                        @elseif ($item->status == 'process')

                                            <span style="
                                                padding:7px 14px;
                                                border-radius:50px;
                                                background:#fef3c7;
                                                color:#92400e;
                                                font-weight:800;
                                            ">
                                                Process
                                            </span>

                                        @elseif ($item->status == 'verified')

                                            <span style="
                                                padding:7px 14px;
                                                border-radius:50px;
                                                background:#dcfce7;
                                                color:#166534;
                                                font-weight:800;
                                            ">
                                                Verified
                                            </span>

                                        @elseif ($item->status == 'failed')

                                            <span style="
                                                padding:7px 14px;
                                                border-radius:50px;
                                                background:#fee2e2;
                                                color:#991b1b;
                                                font-weight:800;
                                            ">
                                                Failed
                                            </span>

                                        @elseif ($item->status == 'rejected')

                                            <span style="
                                                padding:7px 14px;
                                                border-radius:50px;
                                                background:#f3f4f6;
                                                color:#111827;
                                                font-weight:800;
                                            ">
                                                Rejected
                                            </span>

                                        @elseif($item->status == 'checked in')

                                            <span style="
                                                padding:7px 14px;
                                                border-radius:50px;
                                                background:#dbeafe;
                                                color:#1d4ed8;
                                                font-weight:800;
                                            ">
                                                Checked In
                                            </span>

                                        @elseif($item->status == 'checked out')

                                            <span style="
                                                padding:7px 14px;
                                                border-radius:50px;
                                                background:#e5e7eb;
                                                color:#374151;
                                                font-weight:800;
                                            ">
                                                Checked Out
                                            </span>

                                        @else

                                            <span style="
                                                padding:7px 14px;
                                                border-radius:50px;
                                                background:#e0f2fe;
                                                color:#075985;
                                                font-weight:800;
                                            ">
                                                {{ $item->status }}
                                            </span>

                                        @endif

                                    </td>

                                    {{-- AKSI --}}
                                    <td style="vertical-align:middle;">

                                        @if ($item->status == 'canceled')

                                            <span style="color:#b91c1c; font-weight:700;">
                                                Transaction Canceled
                                            </span>

                                        @elseif ($item->status == 'process')

                                            <span style="color:#92400e; font-weight:700;">
                                                Transaction on Process
                                            </span>

                                        @elseif ($item->status == 'verified')

                                            <a href="{{ route('transaction.proof', $item->id) }}"
                                                class="btn text-white btn-sm"
                                                style="
                                                    border-radius:50px;
                                                    background:linear-gradient(135deg,#16a34a,#22c55e);
                                                    padding:8px 18px;
                                                    font-weight:800;
                                                    border:none;
                                                ">
                                                Print Proof
                                            </a>

                                        @elseif ($item->status == 'failed')

                                            <span style="color:#dc2626; font-weight:700;">
                                                Transaction Failed
                                            </span>

                                        @elseif ($item->status == 'rejected')

                                            <p style="
                                                color:#991b1b;
                                                font-weight:700;
                                                margin-bottom:8px;
                                            ">
                                                Bukti pembayaran ditolak.
                                            </p>

                                            <a data-toggle="modal"
                                                data-target="#uploadProof{{ $item->id }}"
                                                class="btn btn-sm text-white"
                                                style="
                                                    border-radius:50px;
                                                    background:linear-gradient(135deg,#1f4e79,#3b82c4);
                                                    padding:8px 18px;
                                                    font-weight:800;
                                                    border:none;
                                                ">
                                                Upload Proof
                                            </a>

                                        @elseif($item->status == 'checked in')

                                            <span style="color:#1d4ed8; font-weight:700;">
                                                Checked In on {{ $item->updated_at }}
                                            </span>

                                        @elseif($item->status == 'checked out')

                                            <span style="color:#64748b; font-weight:700;">
                                                Checked Out on {{ $item->updated_at }}
                                            </span>

                                        @else

                                            <div class="d-flex justify-content-center">

                                                <a href="{{ route('customer.cancel.transaction', $item->id) }}"
                                                    onclick="return confirm('Yakin ingin membatalkan transaksi ini?')"
                                                    class="btn btn-sm text-white mr-2"
                                                    style="
                                                        border-radius:50px;
                                                        background:linear-gradient(135deg,#dc2626,#ef4444);
                                                        padding:8px 18px;
                                                        font-weight:800;
                                                        border:none;
                                                    ">
                                                    Cancel
                                                </a>

                                                <button type="button"
                                                    class="btn btn-sm text-white"
                                                    data-toggle="modal"
                                                    data-target="#payType{{ $item->id }}"
                                                    style="
                                                        border-radius:50px;
                                                        background:linear-gradient(135deg,#1f4e79,#3b82c4);
                                                        padding:8px 18px;
                                                        font-weight:800;
                                                        border:none;
                                                    ">
                                                    Pay
                                                </button>

                                            </div>

                                        @endif

                                        {{-- MODAL UPLOAD PROOF --}}
                                        <div class="modal fade"
                                            id="uploadProof{{ $item->id }}"
                                            tabindex="-1"
                                            role="dialog">

                                            <div class="modal-dialog" role="document">

                                                <div class="modal-content"
                                                    style="
                                                        border-radius:24px;
                                                        overflow:hidden;
                                                        border:none;
                                                    ">

                                                    <div class="modal-header"
                                                        style="
                                                            background:linear-gradient(135deg,#102a43,#1f4e79);
                                                            color:white;
                                                        ">

                                                        <h5 class="modal-title font-weight-bold">
                                                            Upload Payment Proof
                                                        </h5>

                                                        <button type="button"
                                                            class="close text-white"
                                                            data-dismiss="modal">
                                                            <span>&times;</span>
                                                        </button>

                                                    </div>

                                                    <form action="{{ route('upload.proof') }}"
                                                        method="post"
                                                        enctype="multipart/form-data">

                                                        @csrf

                                                        <input type="hidden"
                                                            name="payment_id"
                                                            value="{{ optional($payment)->id }}">

                                                        <div class="modal-body">

                                                            <label style="font-weight:800; color:#102a43;">
                                                                Proof Image
                                                            </label>

                                                            <input id="foto"
                                                                name="foto"
                                                                type="file"
                                                                class="form-control"
                                                                required>

                                                        </div>

                                                        <div class="modal-footer">

                                                            <button type="button"
                                                                class="btn btn-secondary btn-sm"
                                                                data-dismiss="modal">
                                                                Close
                                                            </button>

                                                            <button type="submit"
                                                                class="btn btn-primary btn-sm">
                                                                Pay
                                                            </button>

                                                        </div>

                                                    </form>

                                                </div>

                                            </div>

                                        </div>

                                        {{-- MODAL PAY --}}
                                        <div class="modal fade"
                                            id="payType{{ $item->id }}"
                                            tabindex="-1"
                                            role="dialog">

                                            <div class="modal-dialog" role="document">

                                                <div class="modal-content"
                                                    style="
                                                        border-radius:24px;
                                                        overflow:hidden;
                                                        border:none;
                                                    ">

                                                    <div class="modal-header"
                                                        style="
                                                            background:linear-gradient(135deg,#102a43,#1f4e79);
                                                            color:white;
                                                        ">

                                                        <h5 class="modal-title font-weight-bold">
                                                            Select Payment Type
                                                        </h5>

                                                        <button type="button"
                                                            class="close text-white"
                                                            data-dismiss="modal">
                                                            <span>&times;</span>
                                                        </button>

                                                    </div>

                                                    <form action="{{ route('customer.pay.transaction', $item->id) }}"
                                                        method="post">

                                                        @csrf

                                                        <div class="modal-body">

                                                            <select name="pay_type"
                                                                class="form-control"
                                                                required>

                                                                <option value="dana">DANA</option>
                                                                <option value="ovo">OVO</option>
                                                                <option value="gopay">GOPAY</option>
                                                                <option value="mandiriva">Mandiri VA</option>
                                                                <option value="briva">BRI VA</option>
                                                                <option value="bcava">BCA VA</option>

                                                            </select>

                                                        </div>

                                                        <div class="modal-footer">

                                                            <button type="button"
                                                                class="btn btn-secondary btn-sm"
                                                                data-dismiss="modal">
                                                                Close
                                                            </button>

                                                            <button type="submit"
                                                                class="btn btn-primary btn-sm">
                                                                Pay
                                                            </button>

                                                        </div>

                                                    </form>

                                                </div>

                                            </div>

                                        </div>

                                    </td>

                                </tr>

                            @endforeach

                        @endif

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        {{-- ACTION BOTTOM --}}
        <div class="mt-4 text-right">

            <a href="{{ route('landing') }}"
                class="btn text-white mr-2"
                style="
                    border-radius:50px;
                    background:linear-gradient(135deg,#f59e0b,#f97316);
                    padding:11px 24px;
                    font-weight:800;
                    border:none;
                ">
                Back To Home
            </a>

            @if ($pay != '0')

                <button type="button"
                    class="btn text-white"
                    data-toggle="modal"
                    data-target="#payAllType"
                    style="
                        border-radius:50px;
                        background:linear-gradient(135deg,#0f766e,#14b8a6);
                        padding:11px 24px;
                        font-weight:800;
                        border:none;
                    ">
                    Pay All
                </button>

            @endif

        </div>

        {{-- MODAL PAY ALL --}}
        <div class="modal fade"
            id="payAllType"
            tabindex="-1"
            role="dialog">

            <div class="modal-dialog" role="document">

                <div class="modal-content"
                    style="
                        border-radius:24px;
                        overflow:hidden;
                        border:none;
                    ">

                    <div class="modal-header"
                        style="
                            background:linear-gradient(135deg,#102a43,#1f4e79);
                            color:white;
                        ">

                        <h5 class="modal-title font-weight-bold">
                            Select Payment Type
                        </h5>

                        <button type="button"
                            class="close text-white"
                            data-dismiss="modal">
                            <span>&times;</span>
                        </button>

                    </div>

                    <form action="{{ route('customer.invoice') }}"
                        method="post">

                        @csrf

                        <div class="modal-body">

                            <select name="pay_type"
                                class="form-control"
                                required>

                                <option value="dana">DANA</option>
                                <option value="ovo">OVO</option>
                                <option value="gopay">GOPAY</option>
                                <option value="mandiriva">Mandiri VA</option>
                                <option value="briva">BRI VA</option>
                                <option value="bcava">BCA VA</option>

                            </select>

                        </div>

                        <div class="modal-footer">

                            <button type="button"
                                class="btn btn-secondary btn-sm"
                                data-dismiss="modal">
                                Close
                            </button>

                            <button type="submit"
                                class="btn btn-primary btn-sm">
                                Pay
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection