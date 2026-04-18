@extends('layouts.app')

@section('title', 'Marketing Campaigns')

@section('content')
<div class="page-header">
    <h1 class="page-title">Marketing & Outreach</h1>
    <button onclick="openModal('launchModal')" class="btn btn-primary">
        <ion-icon name="megaphone-outline"></ion-icon> Launch Campaign
    </button>
</div>

@if(session('success'))
<div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
    {{ session('success') }}
</div>
@endif

<div class="glass-card">
    <div class="table-responsive">
        <table class="standard-table">
            <thead>
                <tr>
                    <th>Campaign ID</th>
                    <th>Title</th>
                    <th>Channel</th>
                    <th>Target Audience</th>
                    <th>Budget</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($campaigns as $camp)
                <tr>
                    <td>#{{ $camp->id }}</td>
                    <td>{{ $camp->title }}</td>
                    <td><span class="status-badge" style="background:#e0e7ff; color:#3730a3;">{{ $camp->type }}</span></td>
                    <td>{{ number_format($camp->target_audience_count) }} Leads</td>
                    <td>${{ number_format($camp->budget, 2) }}</td>
                    <td>
                        @php
                            $colors = match($camp->status) {
                                'active' => ['bg' => '#dcfce7', 'text' => '#166534'],
                                'completed' => ['bg' => '#e0e7ff', 'text' => '#3730a3'],
                                'paused' => ['bg' => '#fef9c3', 'text' => '#854d0e'],
                                'draft' => ['bg' => '#f3f4f6', 'text' => '#374151'],
                                default => ['bg' => '#f3f4f6', 'text' => '#374151'],
                            };
                        @endphp
                        <span class="status-badge" style="background: {{ $colors['bg'] }}; color: {{ $colors['text'] }};">
                            {{ ucfirst($camp->status) }}
                        </span>
                    </td>
                    <td>
                        <button onclick="updateCampaign({{ $camp->id }}, '{{ $camp->status }}')" style="background:none;border:none;cursor:pointer;color:var(--primary);font-size:1.2rem;"><ion-icon name="options-outline"></ion-icon></button>
                        <form action="{{ route('marketing.destroy', $camp) }}" method="POST" style="display:inline;" onsubmit="return confirm('Terminate this campaign?')">
                            @csrf @method('DELETE')
                            <button type="submit" style="background:none;border:none;cursor:pointer;color:#ef4444;font-size:1.2rem;margin-left:0.5rem;"><ion-icon name="trash-outline"></ion-icon></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align: center; color: var(--text-muted); padding: 2rem;">No marketing campaigns created yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Launch Modal -->
<div id="launchModal" class="modal" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index: 2000; align-items:center; justify-content:center;">
    <div class="glass-card" style="width: 100%; max-width: 500px; background: white; margin: auto;">
        <h3 style="margin-bottom: 1rem; margin-top: 0;">Launch New Campaign</h3>
        <form action="{{ route('marketing.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 1rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Campaign Title</label>
                <input type="text" name="title" placeholder="e.g. Summer Special 2024" required style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Channel</label>
                <select name="type" required style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
                    <option value="Email">Email Marketing</option>
                    <option value="SMS">SMS Marketing</option>
                    <option value="Social Media">Social Media Ads</option>
                    <option value="Direct Mail">Direct Mail</option>
                </select>
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Target Audience Size</label>
                <input type="number" name="target_audience_count" required style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Budget ($)</label>
                <input type="number" step="0.01" name="budget" required style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
            </div>
            <div style="display:flex; justify-content:flex-end; gap:1rem;">
                <button type="button" onclick="closeModal('launchModal')" class="btn" style="background:#e5e7eb;">Cancel</button>
                <button type="submit" class="btn btn-primary">Start Campaign</button>
            </div>
        </form>
    </div>
</div>

<!-- Update Status Modal -->
<div id="statusModal" class="modal" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index: 2000; align-items:center; justify-content:center;">
    <div class="glass-card" style="width: 100%; max-width: 400px; background: white; margin: auto;">
        <h3 style="margin-bottom: 1rem; margin-top: 0;">Update Status</h3>
        <form id="statusForm" method="POST">
            @csrf @method('PUT')
            <div style="margin-bottom: 1.5rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Set Current Status</label>
                <select name="status" id="campStatus" style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
                    <option value="draft">Draft</option>
                    <option value="active">Active</option>
                    <option value="paused">Paused</option>
                    <option value="completed">Completed</option>
                </select>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:1rem;">
                <button type="button" onclick="closeModal('statusModal')" class="btn" style="background:#e5e7eb;">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openModal(id) {
        document.getElementById(id).style.display = 'flex';
    }
    function closeModal(id) {
        document.getElementById(id).style.display = 'none';
    }
    function updateCampaign(id, currentStatus) {
        document.getElementById('statusForm').action = "/marketing/" + id;
        document.getElementById('campStatus').value = currentStatus;
        openModal('statusModal');
    }
</script>
@endpush
@endsection
