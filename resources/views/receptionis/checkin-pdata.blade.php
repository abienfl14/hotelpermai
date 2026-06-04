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

            <h3 class="text-white text-center font-weight-bold mb-0">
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

            <form action="{{ route('receptionis.checkin.pdata.post') }}"
                method="post">

                @csrf

                <div class="row">

                    {{-- TRANSACTION ID --}}
                    <div class="form-group col-md-6">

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
                        >

                        <datalist id="transactions">

                            @foreach ($transactions as $item)

                                <option value="{{ $item->id }}">
                                    {{ $item->user->name ?? '-' }}
                                </option>

                            @endforeach

                        </datalist>

                    </div>

                    {{-- NAME --}}
                    <div class="form-group col-md-6">

                        <label class="font-weight-bold">
                            Customer Name
                        </label>

                        <input
                            id="name"
                            name="name"
                            type="text"
                            class="form-control modern-input"
                            value="{{ old('name') }}"
                            required
                        >

                    </div>

                </div>

                {{-- ADDRESS --}}
                <div class="form-group">

                    <label class="font-weight-bold">
                        Address
                    </label>

                    <textarea
                        name="address"
                        class="form-control modern-input"
                        rows="4"
                        required
                    >{{ old('address') }}</textarea>

                </div>

                <div class="row">

                    {{-- GENDER --}}
                    <div class="form-group col-md-4">

                        <label class="font-weight-bold d-block mb-2">
                            Gender
                        </label>

                        <div class="custom-control custom-radio mb-2">

                            <input
                                class="custom-control-input"
                                type="radio"
                                name="gender"
                                value="male"
                                id="male">

                            <label class="custom-control-label"
                                for="male">

                                Laki-laki

                            </label>

                        </div>

                        <div class="custom-control custom-radio">

                            <input
                                class="custom-control-input"
                                type="radio"
                                name="gender"
                                value="female"
                                id="female">

                            <label class="custom-control-label"
                                for="female">

                                Perempuan

                            </label>

                        </div>

                    </div>

                    {{-- JOB --}}
                    <div class="form-group col-md-4">

                        <label class="font-weight-bold">
                            Job
                        </label>

                        <input
                            id="job"
                            name="job"
                            type="text"
                            class="form-control modern-input"
                            value="{{ old('job') }}"
                            required
                        >

                    </div>

                    {{-- BIRTHDATE --}}
                    <div class="form-group col-md-4">

                        <label class="font-weight-bold">
                            Birthdate
                        </label>

                        <input
                            id="birthdate"
                            name="birthdate"
                            type="date"
                            class="form-control modern-input"
                            value="{{ old('birthdate') }}"
                            required
                        >

                    </div>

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

            <h3 class="text-white text-center font-weight-bold mb-0">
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
                            <th>Customer</th>
                            <th>Type Kamar</th>
                            <th>Nomor Kamar</th>
                            <th>Jumlah</th>
                            <th>Check In - Out</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach ($datas as $item)

                            @php

                                $rooms = $item->rooms();

                                $firstRoom = $rooms->first();

                                $nomorKamar = $rooms
                                    ->pluck('number')
                                    ->implode(', ');

                            @endphp

                            <tr class="text-center bg-white">

                                <td class="font-weight-bold">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $item->customer->name ?? '-' }}
                                </td>

                                <td>

                                    <span class="badge badge-info px-3 py-2"
                                        style="font-size:13px;">

                                        {{ $firstRoom?->roomType?->name ?? '-' }}

                                    </span>

                                </td>

                                <td>
                                    {{ $nomorKamar ?: '-' }}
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

                                    <a href="{{ route('receptionis.pdata.checkout', $item->id) }}"
                                        class="btn btn-sm text-white"
                                        style="
                                            background:linear-gradient(135deg,#dc2626,#ef4444);
                                            border:none;
                                            border-radius:12px;
                                            padding:8px 18px;
                                            box-shadow:0 8px 20px rgba(220,38,38,.25);
                                        "
                                        onclick="return confirm('Lakukan Checkout pada transaksi ini?')">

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

    textarea.modern-input{

        height:auto !important;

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

        });

    });

</script>

@endsection