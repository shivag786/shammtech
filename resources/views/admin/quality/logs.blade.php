@extends('super_admin_layout.main')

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
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Quality Logs</li>
            </ul>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="qualityLogsTable" class="table table-bordered table-striped table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Quality</th>
                        <th>Encoded Value</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($logs as $log)
                        <tr>
                            <td>{{ $log->id }}</td>
                            <td>{{ $log->quality }}</td>
                            <td>{{ $log->encodedValue }}</td>
                            <td>
                                @if($log->status == 'success')
                                    <span class="badge badge-success">Success</span>
                                @else
                                    <span class="badge badge-danger">{{ ucfirst($log->status) }}</span>
                                @endif
                            </td>
                            <td>{{ $log->created_at }}</td>
                            <td>{{ $log->updated_at }}</td>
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
    $('#qualityLogsTable').DataTable({
        "pageLength": 10,
        "order": [[0, "desc"]],
        "language": {
            "search": "Search logs:",
            "lengthMenu": "Show _MENU_ entries per page",
            "zeroRecords": "No matching records found",
            "info": "Showing page _PAGE_ of _PAGES_",
            "infoEmpty": "No logs available",
            "infoFiltered": "(filtered from _MAX_ total records)"
        }
    });
});
</script>
@endsection
