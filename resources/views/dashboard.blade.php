@extends('layouts.app')

@section('title', 'Admin Dashboard')

@push('styles')
<style>
    .dashboard-tables {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: var(--section-gap);
    }
    .quick-actions {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }
    .action-btn {
        width: 100%;
        padding: 1.25rem;
        border: none;
        border-radius: 14px;
        background: rgba(255,255,255,0.6);
        color: var(--primary);
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        transition: var(--transition-smooth);
        text-decoration: none;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
    }
    .action-btn:hover {
        background: var(--primary);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.2);
    }
    @media (max-width: 1200px) {
        .dashboard-tables { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1 class="page-title">Enterprise Diagnostics</h1>
    <a href="#" class="btn btn-primary"><ion-icon name="cloud-download-outline"></ion-icon> Export Performance Report</a>
</div>

<div class="metrics-grid">
    <div class="glass-card metric-card">
        <div class="metric-icon icon-blue"><ion-icon name="people"></ion-icon></div>
        <div class="metric-info">
            <h3>{{ \App\Models\Employee::count() }}</h3>
            <p>Total Human Capital</p>
        </div>
    </div>
    <div class="glass-card metric-card" style="animation-delay: 0.1s;">
        <div class="metric-icon icon-purple"><ion-icon name="medal"></ion-icon></div>
        <div class="metric-info">
            <h3>{{ \App\Models\Agent::count() }}</h3>
            <p>Active Field Agents</p>
        </div>
    </div>
    <div class="glass-card metric-card" style="animation-delay: 0.2s;">
        <div class="metric-icon icon-green"><ion-icon name="people-circle"></ion-icon></div>
        <div class="metric-info">
            <h3>{{ \App\Models\Client::count() }}</h3>
            <p>Client Portfolio</p>
        </div>
    </div>
    <div class="glass-card metric-card" style="animation-delay: 0.3s;">
        <div class="metric-icon icon-orange"><ion-icon name="cash"></ion-icon></div>
        <div class="metric-info">
            <h3>${{ number_format(\App\Models\Invoice::where('status', 'paid')->sum('amount') / 1000, 1) }}k</h3>
            <p>Annual Net Revenue</p>
        </div>
    </div>
    <div class="glass-card metric-card" style="animation-delay: 0.4s;">
        <div class="metric-icon icon-blue" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);"><ion-icon name="warning"></ion-icon></div>
        <div class="metric-info">
            <h3>{{ \App\Models\Inventory::whereColumn('quantity', '<=', 'min_threshold')->count() }}</h3>
            <p>Critical Stock Alerts</p>
        </div>
    </div>
    <div class="glass-card metric-card" style="animation-delay: 0.5s;">
        <div class="metric-icon icon-green" style="background: linear-gradient(135deg, #fdfcfb 0%, #e2d1c3 100%); color: #444;"><ion-icon name="trending-up"></ion-icon></div>
        <div class="metric-info">
            <h3>{{ \App\Models\Campaign::count() }}</h3>
            <p>Growth Campaigns</p>
        </div>
    </div>
</div>

<div class="dashboard-tables">
    <div class="glass-card" style="animation-delay: 0.6s;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
             <h3 style="margin: 0; font-size: 1.25rem; font-weight: 700;">Personnel Onboarding</h3>
             <a href="/employees" class="btn" style="background: rgba(79, 70, 229, 0.1); color: var(--primary); font-size: 0.75rem; padding: 0.4rem 0.8rem;">Browse Directory</a>
        </div>
        <div class="table-responsive">
            <table class="standard-table">
                <thead>
                    <tr>
                        <th>Personnel Focus</th>
                        <th>Dept / Role</th>
                        <th>Onboarded</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\Employee::with(['department', 'role'])->latest()->take(6)->get() as $emp)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <div style="width: 40px; height: 40px; border-radius: 12px; background: var(--gradient-1); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; font-weight: 800; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                                    {{ substr($emp->first_name, 0, 1) }}{{ substr($emp->last_name, 0, 1) }}
                                </div>
                                <div style="display: flex; flex-direction: column;">
                                    <span style="font-size: 1rem; font-weight: 600;">{{ $emp->first_name }} {{ $emp->last_name }}</span>
                                    <span style="font-size: 0.75rem; color: var(--text-muted); opacity: 0.8;">{{ $emp->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; flex-direction: column;">
                                <span style="font-size: 0.9rem; font-weight: 500;">{{ $emp->department->name ?? 'Unassigned' }}</span>
                                <span style="font-size: 0.75rem; color: var(--text-muted);">{{ $emp->role->name ?? 'Support' }}</span>
                            </div>
                        </td>
                        <td style="font-size: 0.85rem; color: var(--text-muted);">{{ \Carbon\Carbon::parse($emp->joining_date)->format('M d, Y') }}</td>
                        <td><span class="status-badge status-{{ strtolower($emp->status) }}">{{ ucfirst($emp->status) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align: center; padding: 3rem; color: var(--text-muted);">No operational personnel records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="glass-card" style="animation-delay: 0.75s;">
        <h3 style="margin-top: 0; margin-bottom: 2rem; font-size: 1.25rem; font-weight: 700;">Operational Shortcuts</h3>
        <div class="quick-actions">
            <a href="/employees/create" class="action-btn"><ion-icon name="person-add-outline"></ion-icon> Onboard New Member</a>
            <a href="/fingerprints" class="action-btn"><ion-icon name="finger-print-outline"></ion-icon> Security Scans</a>
            <a href="/billing" class="action-btn"><ion-icon name="receipt-outline"></ion-icon> Review Finance Payouts</a>
            <a href="/marketing" class="action-btn"><ion-icon name="megaphone-outline"></ion-icon> Launch New Campaign</a>
            <a href="/inventory" class="action-btn"><ion-icon name="cube-outline"></ion-icon> Stock Inventory Audit</a>
        </div>
    </div>
</div>
@endsection
