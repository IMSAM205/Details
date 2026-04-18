@extends('layouts.app')

@section('title', 'Employee Profile: ' . $employee->first_name)

@section('content')
<div class="page-header">
    <div style="display: flex; align-items: center; gap: 1rem;">
        <div style="width: 60px; height: 60px; border-radius: 12px; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 700;">
            {{ substr($employee->first_name, 0, 1) }}{{ substr($employee->last_name, 0, 1) }}
        </div>
        <div>
            <h1 class="page-title" style="margin: 0;">{{ $employee->first_name }} {{ $employee->last_name }}</h1>
            <p style="margin: 0; color: var(--text-muted); font-size: 0.875rem;">{{ $employee->role->name ?? 'Role Unassigned' }} • {{ $employee->department->name ?? 'Dept Unassigned' }}</p>
        </div>
    </div>
    <div style="display: flex; gap: 1rem;">
        <a href="{{ route('employees.edit', $employee) }}" class="btn" style="background: white; border: 1px solid #ddd;">Edit Profile</a>
        <a href="{{ route('employees.index') }}" class="btn" style="background:#e5e7eb;">Back</a>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 2.5fr; gap: var(--section-gap);">
    <!-- SIDEBAR: Key Info -->
    <div style="display: flex; flex-direction: column; gap: var(--section-gap);">
        <div class="glass-card">
            <h3 style="margin-top: 0; font-size: 1rem; border-bottom: 1px solid #eee; padding-bottom: 0.5rem;">Quick Contact</h3>
            <div style="display: flex; flex-direction: column; gap: 1rem; margin-top: 1rem;">
                <div style="display: flex; gap: 0.75rem; align-items: center;">
                    <ion-icon name="mail-outline" style="color: var(--primary)"></ion-icon>
                    <span style="font-size: 0.85rem;">{{ $employee->email }}</span>
                </div>
                <div style="display: flex; gap: 0.75rem; align-items: center;">
                    <ion-icon name="call-outline" style="color: var(--primary)"></ion-icon>
                    <span style="font-size: 0.85rem;">{{ $employee->phone ?? 'NR' }}</span>
                </div>
                <div style="display: flex; gap: 0.75rem; align-items: center;">
                    <ion-icon name="location-outline" style="color: var(--primary)"></ion-icon>
                    <span style="font-size: 0.85rem;">{{ $employee->address ?? 'No Address' }}</span>
                </div>
            </div>
        </div>

        <div class="glass-card">
            <h3 style="margin-top: 0; font-size: 1rem; border-bottom: 1px solid #eee; padding-bottom: 0.5rem;">Employment Data</h3>
            <table style="width: 100%; font-size: 0.85rem; margin-top: 1rem;">
                <tr style="height: 2.5rem;">
                    <td style="color: var(--text-muted)">Status</td>
                    <td style="text-align: right;"><span class="status-badge status-{{ $employee->status }}">{{ ucfirst($employee->status) }}</span></td>
                </tr>
                <tr style="height: 2.5rem;">
                    <td style="color: var(--text-muted)">Joined</td>
                    <td style="text-align: right; font-weight: 600;">{{ \Carbon\Carbon::parse($employee->joining_date)->format('M d, Y') }}</td>
                </tr>
                <tr style="height: 2.5rem;">
                    <td style="color: var(--text-muted)">Tenure</td>
                    <td style="text-align: right;">{{ \Carbon\Carbon::parse($employee->joining_date)->diffForHumans(null, true) }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- MAIN: Full Details -->
    <div style="display: flex; flex-direction: column; gap: var(--section-gap);">
        <div class="glass-card">
            <h3 style="margin-top: 0; color: var(--primary); font-size: 1.1rem; border-bottom: 2px solid #f3f4f6; padding-bottom: 0.5rem;">
                Detailed Profile Information
            </h3>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-top: 1.5rem;">
                <div>
                    <h4 style="font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted); letter-spacing: 1px;">Biographical</h4>
                    <div style="margin-top: 0.5rem;">
                        <p style="margin: 0.25rem 0;"><strong>Gender:</strong> {{ ucfirst($employee->gender) }}</p>
                        <p style="margin: 0.25rem 0;"><strong>Date of Birth:</strong> {{ $employee->dob ? \Carbon\Carbon::parse($employee->dob)->format('M d, Y') : 'N/A' }}</p>
                        <p style="margin: 0.25rem 0;"><strong>National ID:</strong> {{ $employee->national_id ?? 'Not Provided' }}</p>
                    </div>
                </div>
                <div>
                    <h4 style="font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted); letter-spacing: 1px;">Banking & Emergency</h4>
                    <div style="margin-top: 0.5rem;">
                        <p style="margin: 0.25rem 0;"><strong>Bank Acc:</strong> <code style="background: #f3f4f6; padding: 2px 4px; border-radius: 4px;">{{ $employee->bank_account_number ?? 'N/A' }}</code></p>
                        <p style="margin: 0.25rem 0;"><strong>Emergency:</strong> {{ $employee->emergency_contact ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-card">
            <h3 style="margin-top: 0; color: var(--primary); font-size: 1.1rem; border-bottom: 2px solid #f3f4f6; padding-bottom: 0.5rem;">
                Recent Biometric Activity
            </h3>
            <div class="table-responsive" style="margin-top: 1rem;">
                <table class="standard-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Time In</th>
                            <th>Time Out</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employee->attendances as $attn)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($attn->date)->format('D, M d, Y') }}</td>
                            <td>{{ $attn->check_in }}</td>
                            <td>{{ $attn->check_out ?? '--:--' }}</td>
                            <td><span class="status-badge {{ $attn->status == 'late' ? 'status-terminated' : 'status-present' }}">{{ ucfirst($attn->status) }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" style="text-align: center; padding: 1.5rem;">No recent presence logs.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
