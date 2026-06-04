@php
    if (Auth::user()->role === 'admin') {
        $layoutDirectory = 'layouts.adminlte';
    } elseif (Auth::user()->role === 'resepsionis') {
        $layoutDirectory = 'layouts.app';
    } else {
        $layoutDirectory = 'layouts.app';
    }
@endphp

@extends($layoutDirectory)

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
                Log Activities
            </h2>

            <p class="text-center text-light mb-0 mt-2">
                Riwayat aktivitas transaksi dan perubahan status pada sistem hotel
            </p>

        </div>

        <div class="card-body"
            style="
                background:#f4f7fb;
                padding:28px;
            ">

            <div class="table-responsive">

                <table id="log"
                    class="table table-hover align-middle"
                    style="width:100%">

                    <thead
                        style="
                            background:#102a43;
                            color:white;
                        ">

                        <tr class="text-center">
                            <th>No</th>
                            <th>Log Activity</th>
                            <th>Transaction ID</th>
                            <th>Executor ID</th>
                            <th>Date Time</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach ($datas as $item)

                            <tr class="text-center bg-white">

                                <td class="font-weight-bold">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <span class="badge badge-info px-3 py-2"
                                        style="font-size:13px;">
                                        {{ $item->log }}
                                    </span>
                                </td>

                                <td>
                                    <span class="font-weight-bold text-primary">
                                        #{{ $item->transaction_id }}
                                    </span>
                                </td>

                                <td>
                                    <span class="font-weight-bold">
                                        {{ $item->executor_id }}
                                    </span>
                                </td>

                                <td>
                                    <span class="text-muted">
                                        {{ $item->created_at }}
                                    </span>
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

@section('js')
<script src="{{ asset('js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('js/jszip.min.js') }}"></script>
<script src="{{ asset('js/pdfmake.min.js') }}"></script>
<script src="{{ asset('js/vfs_fonts.js') }}"></script>
<script src="{{ asset('js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('js/buttons.print.min.js') }}"></script>

<script>
    $(function () {
        $("#log").DataTable({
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

@section('script')
<script src="{{ asset('js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('js/jszip.min.js') }}"></script>
<script src="{{ asset('js/pdfmake.min.js') }}"></script>
<script src="{{ asset('js/vfs_fonts.js') }}"></script>
<script src="{{ asset('js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('js/buttons.print.min.js') }}"></script>

<script>
    $(function () {
        if (!$.fn.DataTable.isDataTable("#log")) {
            $("#log").DataTable({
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
        }
    });
</script>
@endsection