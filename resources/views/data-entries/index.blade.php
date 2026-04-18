@extends('layouts.app')

@section('title', 'Data Entry Management')

@section('content')
<div class="page-header">
    <h1 class="page-title">Operational Data Records</h1>
    <button onclick="openModal('addModal')" class="btn btn-primary">
        <ion-icon name="add-circle-outline"></ion-icon> New Entry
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
                    <th>Entry ID</th>
                    <th>Record Type</th>
                    <th>Entered By</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($entries as $entry)
                <tr>
                    <td>#{{ $entry->id }}</td>
                    <td><span style="font-weight: 600; color: var(--primary);">{{ $entry->record_type }}</span></td>
                    <td>{{ $entry->user->name ?? 'System' }}</td>
                    <td>
                        @php
                            $statusColors = [
                                'pending' => ['bg' => '#fef9c3', 'text' => '#854d0e'],
                                'approved' => ['bg' => '#dcfce7', 'text' => '#166534'],
                                'rejected' => ['bg' => '#fee2e2', 'text' => '#991b1b'],
                            ];
                            $colors = $statusColors[$entry->status] ?? $statusColors['pending'];
                        @endphp
                        <span class="status-badge" style="background: {{ $colors['bg'] }}; color: {{ $colors['text'] }};">
                            {{ ucfirst($entry->status) }}
                        </span>
                    </td>
                    <td>{{ $entry->created_at->format('M d, Y H:i') }}</td>
                    <td>
                        <button onclick="viewData({{ $entry->id }}, '{{ addslashes(json_encode($entry->data_payload)) }}')" style="background:none;border:none;cursor:pointer;color:var(--primary);font-size:1.2rem;"><ion-icon name="eye-outline"></ion-icon></button>
                        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'manager')
                        <button onclick="approveEntry({{ $entry->id }}, '{{ $entry->status }}')" style="background:none;border:none;cursor:pointer;color:var(--gradient-2);font-size:1.2rem;margin-left:0.5rem;"><ion-icon name="checkmark-done-outline"></ion-icon></button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align: center; color: var(--text-muted); padding: 2rem;">No data records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div id="addModal" class="modal" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index: 2000; align-items:center; justify-content:center;">
    <div class="glass-card" style="width: 100%; max-width: 600px; background: white; margin: auto;">
        <h3 style="margin-bottom: 1rem; margin-top: 0;">New Data Entry</h3>
        <form action="{{ route('data-entries.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 1rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Record Type</label>
                <input type="text" name="record_type" placeholder="e.g. Lead, Inventory Audit, Marketing Lead" required style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Data Payload (JSON format)</label>
                <textarea name="data_payload" placeholder='{"key": "value", "customer": "John Doe"}' required style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px; height: 150px; font-family: monospace;"></textarea>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:1rem;">
                <button type="button" onclick="closeModal('addModal')" class="btn" style="background:#e5e7eb;">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Record</button>
            </div>
        </form>
    </div>
</div>

<!-- View Modal -->
<div id="viewModal" class="modal" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index: 2000; align-items:center; justify-content:center;">
    <div class="glass-card" style="width: 100%; max-width: 600px; background: white; margin: auto;">
        <h3 style="margin-bottom: 1rem; margin-top: 0;">Record Details</h3>
        <pre id="jsonViewer" style="background: #f4f4f4; padding: 1rem; border-radius: 8px; overflow: auto; max-height: 400px;"></pre>
        <div style="display:flex; justify-content:flex-end; margin-top: 1.5rem;">
            <button type="button" onclick="closeModal('viewModal')" class="btn btn-primary">Close</button>
        </div>
    </div>
</div>

<!-- Approval Modal -->
<div id="approvalModal" class="modal" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index: 2000; align-items:center; justify-content:center;">
    <div class="glass-card" style="width: 100%; max-width: 400px; background: white; margin: auto;">
        <h3 style="margin-bottom: 1rem; margin-top: 0;">Review Entry</h3>
        <form id="approvalForm" method="POST">
            @csrf @method('PUT')
            <div style="margin-bottom: 1.5rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Set Status</label>
                <select name="status" id="approvalStatus" style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:1rem;">
                <button type="button" onclick="closeModal('approvalModal')" class="btn" style="background:#e5e7eb;">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Status</button>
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
    function viewData(id, jsonStr) {
        try {
            const data = JSON.parse(jsonStr);
            document.getElementById('jsonViewer').textContent = JSON.stringify(data, null, 4);
            openModal('viewModal');
        } catch(e) {
            alert('Error parsing JSON data');
        }
    }
    function approveEntry(id, currentStatus) {
        document.getElementById('approvalForm').action = "/data-entries/" + id;
        document.getElementById('approvalStatus').value = currentStatus;
        openModal('approvalModal');
    }
</script>
@endpush
@endsection
