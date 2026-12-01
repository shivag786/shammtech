@extends('user_layout.main')

@section('template_title')
    Quality Logs
@endsection

@section('content')

<div class="page-header">
    <div class="row align-items-center">
        <div class="col-sm-7 col-auto">
            <h3 class="page-title">
                <i class="fa-solid fa-clipboard-list text-primary"></i> Quality Logs
            </h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/user/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Quality Logs</li>
            </ul>
        </div>
    </div>
</div>

<style>
    /* Overlay Loader (Fix Visible Issue) */
    #loaderOverlay {
        position: absolute;
        inset: 0;
        background: rgba(255,255,255,0.75);
        display: none;
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }
</style>

<div class="card col-12 col-md-8 position-relative">

    <!-- Loader -->
    <div id="loaderOverlay">
        <div class="spinner-border text-primary" role="status"></div>
    </div>

    <div class="card-header" style="background:#1e3c72;">
        <div class="row align-items-center">
            <div class="col-md-3">
                <h5 class="text-left mb-0 text-white">Quality Logs</h5>
            </div>

            <div class="col-md-9 text-end header-items">

                <!-- Credits -->
                <span class="badge bg-light text-dark p-2">
                    Available Credits: <b>{{ $availableCredits ?? 120 }}</b>
                </span>

                <!-- Upgrade -->
                <a href="{{ url('/package') }}" class="btn ms-2 p-1 btn-success btn-sm">
                    Upgrade Limit
                </a>

                <!-- Filter -->
                <select id="filterRange" class="form-control ms-2 form-control-sm d-inline-block w-auto">
                    <option value="today" selected>Today</option>
                    <option value="yesterday">Yesterday</option>
                    <option value="7days">Last 7 Days</option>
                    <option value="3months">Last 3 Months</option>
                    <option value="custom">Custom Range</option>
                </select>

                <!-- Custom Range -->
                <div id="customRangeInputs" class="d-none mt-2 text-end">
                    <input type="date" id="startDate" class="form-control form-control-sm d-inline-block w-auto">
                    <input type="date" id="endDate" class="form-control form-control-sm d-inline-block w-auto">
                    <button id="applyCustom" class="btn btn-primary btn-sm ms-1">Apply</button>
                </div>

            </div>
        </div>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table id="qualityLogsTable" class="table table-bordered text-center table-striped table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($logs as $log)
                        <tr>
                            <td>{{ $log->id }}</td>
                            <td>{{ $log->created_at }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection

@section('script')
<script>
$(document).ready(function() {

    let table = $('#qualityLogsTable').DataTable({
        pageLength: 10,
        order: [[0, "desc"]],
    });

    /* LOADER FUNCTIONS */
    function showLoader() {
        $("#loaderOverlay").css("display", "flex");
    }
    function hideLoader() {
        $("#loaderOverlay").hide();
    }

    /* CUSTOM RANGE SHOW/HIDE */
    $('#filterRange').change(function() {

        let range = $(this).val();

        if (range === "custom") {
            $('#customRangeInputs').removeClass('d-none');
        } else {
            $('#customRangeInputs').addClass('d-none');
            loadFilteredData(range);
        }
    });

    /* APPLY CUSTOM RANGE */
    $('#applyCustom').click(function() {

        let start = $('#startDate').val();
        let end = $('#endDate').val();

        if (!start || !end) {
            alert("Please select both start and end dates!");
            return;
        }

        loadFilteredData("custom", start, end);
    });

    /* AJAX LOADER + FILTER */
    function loadFilteredData(range, start = null, end = null) {

        showLoader();

        $.ajax({
            url: "{{ url('/user/quality/logs/filter') }}",
            type: "GET",
            data: { range: range, start: start, end: end },

            success: function(response) {

                table.clear();

                response.forEach(function(log) {
                    table.row.add([
                        log.id,
                        log.created_at
                    ]);
                });

                table.draw(false);
                hideLoader();
            }
        });
    }

});
</script>
@endsection
