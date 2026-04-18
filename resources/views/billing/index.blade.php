@extends('layouts.app')

@section('title', 'Finance & Billing')

@section('content')
<div class="page-header">
    <h1 class="page-title">Invoices & Billing</h1>
    <button onclick="openModal('addModal')" class="btn btn-primary">
        <ion-icon name="add-outline"></ion-icon> Generate Invoice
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
                    <th>Invoice #</th>
                    <th>Client</th>
                    <th>Amount</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                <tr>
                    <td><span style="font-weight: 700;">{{ $inv->invoice_number }}</span></td>
                    <td>{{ $inv->client->name ?? 'N/A' }}</td>
                    <td><span style="font-weight: 600;">${{ number_format($inv->amount, 2) }}</span></td>
                    <td>{{ \Carbon\Carbon::parse($inv->due_date)->format('M d, Y') }}</td>
                    <td>
                        @php
                            $colors = match($inv->status) {
                                'paid' => ['bg' => '#dcfce7', 'text' => '#166534'],
                                'unpaid' => ['bg' => '#fee2e2', 'text' => '#991b1b'],
                                'pending' => ['bg' => '#fef9c3', 'text' => '#854d0e'],
                                'cancelled' => ['bg' => '#f3f4f6', 'text' => '#374151'],
                                default => ['bg' => '#f3f4f6', 'text' => '#374151'],
                            };
                        @endphp
                        <span class="status-badge" style="background: {{ $colors['bg'] }}; color: {{ $colors['text'] }};">
                            {{ ucfirst($inv->status) }}
                        </span>
                    </td>
                    <td>
                        <button onclick="updateStatus({{ $inv->id }}, '{{ $inv->status }}')" style="background:none;border:none;cursor:pointer;color:var(--primary);font-size:1.2rem;"><ion-icon name="create-outline"></ion-icon></button>
                        <a href="{{ route('billing.download', $inv) }}" style="color:var(--gradient-2); font-size:1.2rem; margin-left:0.5rem;"><ion-icon name="download-outline"></ion-icon></a>
                        <form action="{{ route('billing.destroy', $inv) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this invoice?')">
                            @csrf @method('DELETE')
                            <button type="submit" style="background:none;border:none;cursor:pointer;color:#ef4444;font-size:1.2rem;margin-left:0.5rem;"><ion-icon name="trash-outline"></ion-icon></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align: center; color: var(--text-muted); padding: 2rem;">No invoices generated.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div id="addModal" class="modal" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index: 2000; align-items:center; justify-content:center;">
    <div class="glass-card" style="width: 100%; max-width: 500px; background: white; margin: auto;">
        <h3 style="margin-bottom: 1rem; margin-top: 0;">Generate New Invoice</h3>
        <form action="{{ route('billing.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 1rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Select Client</label>
                <select name="client_id" required style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
                    <option value="">Choose Client</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}">{{ $client->name }} ({{ $client->company }})</option>
                    @endforeach
                </select>
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Amount ($)</label>
                <input type="number" step="0.01" name="amount" required style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Due Date</label>
                <input type="date" name="due_date" required style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
            </div>
            <div style="display:flex; justify-content:flex-end; gap:1rem;">
                <button type="button" onclick="closeModal('addModal')" class="btn" style="background:#e5e7eb;">Cancel</button>
                <button type="submit" class="btn btn-primary">Create Invoice</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Status Modal -->
<div id="statusModal" class="modal" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index: 2000; align-items:center; justify-content:center;">
    <div class="glass-card" style="width: 100%; max-width: 400px; background: white; margin: auto;">
        <h3 style="margin-bottom: 1rem; margin-top: 0;">Update Invoice Status</h3>
        <form id="statusForm" method="POST">
            @csrf @method('PUT')
            <div style="margin-bottom: 1.5rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Set Status</label>
                <select name="status" id="invStatus" style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
                    <option value="unpaid">Unpaid</option>
                    <option value="paid">Paid</option>
                    <option value="pending">Pending</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:1rem;">
                <button type="button" onclick="closeModal('statusModal')" class="btn" style="background:#e5e7eb;">Cancel</button>
                <button type="submit" class="btn btn-primary">Update</button>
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
    function updateStatus(id, currentStatus) {
        document.getElementById('statusForm').action = "/billing/" + id;
        document.getElementById('invStatus').value = currentStatus;
        openModal('statusModal');
    }
</script>
@endpush
@endsection
