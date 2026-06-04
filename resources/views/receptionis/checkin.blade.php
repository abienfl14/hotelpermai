@extends('layouts.app')

@section('content')

<div class="container-fluid py-3">

    {{-- FORM CARD --}}
    <div class="card border-0 shadow-lg mb-4"
        style="
            border-radius:24px;
            overflow:hidden;
        ">

        <div class="card-header border-0"
            style="
                background:linear-gradient(135deg,#102a43,#1f4e79);
                padding:24px;
            ">

            <h3 class="text-center text-white font-weight-bold mb-0">
                Check In Customer
            </h3>

        </div>

        <div class="card-body"
            style="
                background:#f4f7fb;
                padding:35px;
            ">

            @if (session('status'))

                <div class="alert alert-success border-0 shadow-sm">
                    {{ session('status') }}
                </div>

            @endif

            @if (session('error'))

                <div class="alert alert-danger border-0 shadow-sm">
                    {{ session('error') }}
                </div>

            @endif

            <form action="{{ route('receptionis.checkin.post') }}"
                method="post">

                @csrf

                <div class="form-group">

                    <label class="font-weight-bold">
                        Transaction ID
                    </label>

                    <input
                        list="transactions"
                        id="transaction_id"
                        name="transaction_id"
                        type="text"
                        class="form-control modern-input @error('transaction_id') is-invalid @enderror"
                        value="{{ old('transaction_id') }}"
                        required
                        autocomplete="off"
                        autofocus
                    >

                    <datalist id="transactions">

                        @foreach ($transactions as $item)

                            <option value="{{ $item->id }}">
                                {{ $item->user->name ?? '-' }}
                            </option>

                        @endforeach

                    </datalist>

                    @error('transaction_id')

                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>

                    @enderror

                </div>

                <button type="submit"
                    class="btn text-white float-right"
                    style="
                        background:linear-gradient(135deg,#1f4e79,#3b82c4);
                        border:none;
                        border-radius:14px;
                        padding:12px 28px;
                        box-shadow:0 10px 24px rgba(31,78,121,.25);
                    ">

                    <i class="fas fa-paper-plane mr-1"></i>
                    Submit Check In

                </button>

            </form>

        </div>

    </div>

    {{-- TABLE CARD --}}
    <div class="card border-0 shadow-lg"
        style="
            border-radius:24px;
            overflow:hidden;
        ">

        <div class="card-header border-0"
            style="
                background:linear-gradient(135deg,#0f766e,#14b8a6);
                padding:24px;
            ">

            <h3 class="text-center text-white font-weight-bold mb-0">
                Checked In Customer
            </h3>

        </div>

        <div class="card-body"
            style="
                background:#f4f7fb;
            ">

            <div class="table-responsive">

                <table id="transaction"
                    class="table table-hover align-middle">

                    <thead
                        style="
                            background:#102a43;
                            color:white;
                        ">

                        <tr class="text-center">

                            <th>No</th>
                            <th>Customer Name</th>
                            <th>Type Kamar</th>
                            <th>Nomor Kamar</th>
                            <th>Jumlah Pesanan</th>
                            <th>Check In - Out</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach ($datas as $item)

                            @php

                                $rooms = $item->rooms();

                                $roomNumbers = $rooms
                                    ->pluck('number')
                                    ->implode(', ');

                                $firstRoom = $rooms->first();

                                $roomType = '-';

                                if ($firstRoom && $firstRoom->roomType) {

                                    $roomType = $firstRoom
                                        ->roomType
                                        ->name;

                                }

                            @endphp

                            <tr class="text-center bg-white">

                                <td class="font-weight-bold">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $item->user->name ?? '-' }}
                                </td>

                                <td>

                                    <span class="badge badge-info px-3 py-2"
                                        style="font-size:13px;">

                                        {{ $roomType }}

                                    </span>

                                </td>

                                <td>
                                    {{ $roomNumbers ?: '-' }}
                                </td>

                                <td>
                                    {{ $item->many_room }}
                                </td>

                                <td>

                                    <small>

                                        {{ $item->check_in }}

                                        <br>

                                        s/d

                                        <br>

                                        {{ $item->check_out }}

                                    </small>

                                </td>

                                <td>
                                    {{ $item->created_at->diffForHumans() }}
                                </td>

                                <td>

                                    <a href="{{ route('receptionis.checkout', $item->id) }}"
                                        class="btn btn-sm text-white"
                                        style="
                                            background:linear-gradient(135deg,#dc2626,#ef4444);
                                            border:none;
                                            border-radius:12px;
                                            padding:8px 18px;
                                            box-shadow:0 8px 20px rgba(220,38,38,.25);
                                        "
                                        onclick="return confirm('Lakukan Checkout pada transaksi {{ $item->user->name ?? 'Customer' }}?')">

                                        <i class="fas fa-sign-out-alt mr-1"></i>
                                        Check Out

                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection

@section('script')

<style>

    .modern-input{

        border-radius:14px !important;
        border:1px solid #d8e2ef !important;
        height:48px !important;
        box-shadow:none !important;

    }

    .modern-input:focus{

        border-color:#1f4e79 !important;
        box-shadow:0 0 0 0.2rem rgba(31,78,121,.15) !important;

    }

</style>

<script>

    $(function () {

        $("#transaction").DataTable({

            responsive: true,
            paging: false,

            buttons: [
                "copy",
                "csv",
                "excel",
                "pdf",
                "print",
                "colvis"
            ]

        });

    });

</script>

@endsection