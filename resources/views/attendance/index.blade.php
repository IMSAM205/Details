@extends('layouts.app')

@section('title', 'Attendance Log')

@section('content')
<div class="page-header">
    <h1 class="page-title">Attendance Log</h1>
    <button class="btn btn-primary">
        <ion-icon name="filter-outline"></ion-icon> Filter by Date
    </button>
</div>

<div class="glass-card">
    <div class="table-responsive">
        <table class="standard-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Employee Name</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $att)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($att->date)->format('M d, Y') }}</td>
                    <td>{{ $att->employee->first_name ?? 'Unknown' }} {{ $att->employee->last_name ?? '' }}</td>
                    <td>{{ $att->check_in ?? '--:--' }}</td>
                    <td>{{ $att->check_out ?? '--:--' }}</td>
                    <td><span class="status-badge status-{{ strtolower($att->status) }}">{{ ucfirst($att->status) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align: center; color: var(--text-muted); padding: 2rem;">No attendance records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
