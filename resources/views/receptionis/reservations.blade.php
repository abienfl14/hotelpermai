@extends('layouts.app')

@section('content')

<div class="container-fluid py-3">

    <div class="card border-0 shadow-lg"
        style="
            border-radius:24px;
            overflow:hidden;
        ">

        <div class="card-header border-0"
            style="
                background:linear-gradient(135deg,#102a43,#1f4e79);
                padding:28px;
            ">

            <h2 class="text-center text-white font-weight-bold mb-0">
                Daftar Transaksi Customer
            </h2>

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
                            <th>Phone</th>
                            <th>Tipe Kamar</th>
                            <th>Jumlah</th>
                            <th>Check In - Out</th>
                            <th>Tanggal</th>
                            <th>Harga</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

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

                        @endphp

                        <tr class="text-center bg-white">

                            <td class="font-weight-bold">
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                <span class="font-weight-bold text-dark">
                                    {{ $item->user->name }}
                                </span>
                            </td>

                            <td>
                                {{ $item->user->phone }}
                            </td>

                            <td>
                                <span class="badge badge-info px-3 py-2"
                                    style="font-size:13px;">
                                    {{ optional(optional($firstRoom)->roomType)->name ?? '-' }}
                                </span>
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

                            <td class="text-success font-weight-bold">
                                @currency(
                                    optional(optional($firstRoom)->roomType)->price ?? 0
                                )
                            </td>

                            <td class="text-primary font-weight-bold">
                                @currency(
                                    optional($payment)->price ?? 0
                                )
                            </td>

                            <td>

                                @if($item->status == 'process')

                                    <span class="badge badge-warning px-3 py-2">
                                        Process
                                    </span>

                                @elseif($item->status == 'verified')

                                    <span class="badge badge-success px-3 py-2">
                                        Verified
                                    </span>

                                @elseif($item->status == 'checked in')

                                    <span class="badge badge-primary px-3 py-2">
                                        Checked In
                                    </span>

                                @elseif($item->status == 'checked out')

                                    <span class="badge badge-secondary px-3 py-2">
                                        Checked Out
                                    </span>

                                @elseif($item->status == 'failed')

                                    <span class="badge badge-danger px-3 py-2">
                                        Failed
                                    </span>

                                @elseif($item->status == 'rejected')

                                    <span class="badge badge-dark px-3 py-2">
                                        Rejected
                                    </span>

                                @else

                                    <span class="badge badge-light px-3 py-2">
                                        {{ ucfirst($item->status) }}
                                    </span>

                                @endif

                            </td>

                            <td>

                                @if ($item->status == 'process')

                                    <button
                                        class="btn btn-sm text-white"
                                        style="
                                            background:linear-gradient(135deg,#1f4e79,#3b82c4);
                                            border:none;
                                            border-radius:12px;
                                            padding:8px 18px;
                                            box-shadow:0 8px 20px rgba(31,78,121,.25);
                                        "
                                        data-toggle="modal"
                                        data-target="#proof{{ $item->id }}">

                                        <i class="fas fa-image mr-1"></i>
                                        Proof

                                    </button>

                                    <div class="modal fade"
                                        id="proof{{ $item->id }}"
                                        tabindex="-1">

                                        <div class="modal-dialog modal-lg">

                                            <div class="modal-content"
                                                style="
                                                    border-radius:20px;
                                                    overflow:hidden;
                                                ">

                                                <div class="modal-header"
                                                    style="
                                                        background:#102a43;
                                                        color:white;
                                                    ">

                                                    <h5 class="modal-title">
                                                        Payment Proof
                                                    </h5>

                                                    <button type="button"
                                                        class="close text-white"
                                                        data-dismiss="modal">

                                                        <span>&times;</span>

                                                    </button>

                                                </div>

                                                <div class="modal-body text-center">

                                                    <img
                                                        src="{{ asset('images/bukti/'.(optional($payment)->bukti ?? 'default.jpg')) }}"
                                                        class="img-fluid rounded shadow">

                                                </div>

                                                <div class="modal-footer">

                                                    <a href="{{ route('receptionis.toverified', $item->id) }}"
                                                        onclick="return confirm('Verify this transaction?')"
                                                        class="btn btn-success">

                                                        Verify

                                                    </a>

                                                    <a href="{{ route('receptionis.torejected', $item->id) }}"
                                                        onclick="return confirm('Reject this transaction?')"
                                                        class="btn btn-danger">

                                                        Reject

                                                    </a>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                @elseif($item->status == 'verified')

                                    <span class="text-success font-weight-bold">
                                        Transaction Success
                                    </span>

                                @elseif($item->status == 'checked in')

                                    <span class="text-primary">
                                        Checked In
                                    </span>

                                @elseif($item->status == 'checked out')

                                    <span class="text-secondary">
                                        Checked Out
                                    </span>

                                @elseif($item->status == 'failed')

                                    <span class="text-danger">
                                        Transaction Failed
                                    </span>

                                @elseif($item->status == 'rejected')

                                    <span class="text-dark">
                                        Rejected
                                    </span>

                                @endif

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

<script src="{{ asset('js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('js/jszip.min.js') }}"></script>
<script src="{{ asset('js/pdfmake.min.js') }}"></script>
<script src="{{ asset('js/vfs_fonts.js') }}"></script>
<script src="{{ asset('js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('js/buttons.print.min.js') }}"></script>

<script>

    $(function() {

        $("#transaction").DataTable({

            responsive: true,
            paging: false,
            dom: 'Bfrtip',

            buttons: [
                "copy",
                "csv",
                "excel",
                "pdf",
                "print"
            ]

        });

    });

</script>

@endsection