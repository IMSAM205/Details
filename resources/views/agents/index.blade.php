@extends('layouts.app')

@section('title', 'Agent Management')

@section('content')
<div class="page-header">
    <h1 class="page-title">Agent Network</h1>
    <button onclick="openModal('addModal')" class="btn btn-primary">
        <ion-icon name="person-add-outline"></ion-icon> Register Agent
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
                    <th>Agent Name</th>
                    <th>Region</th>
                    <th>Performance</th>
                    <th>Commission Earned</th>
                    <th>Clients Assigned</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($agents as $agent)
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <div style="width: 32px; height: 32px; border-radius: 50%; background: var(--gradient-2); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: bold;">
                                {{ substr($agent->user->name ?? 'A', 0, 1) }}
                            </div>
                            {{ $agent->user->name ?? 'Unknown User' }}
                        </div>
                    </td>
                    <td>{{ $agent->region ?? 'Global' }}</td>
                    <td><span class="status-badge" style="background: #fef9c3; color: #854d0e;">{{ $agent->performance_rating }}</span></td>
                    <td>${{ number_format($agent->total_commission, 2) }}</td>
                    <td>{{ $agent->clients_count ?? 0 }} Clients</td>
                    <td>
                        <button onclick="editAgent({{ $agent->id }}, '{{ $agent->region }}', '{{ $agent->performance_rating }}', '{{ $agent->total_commission }}')" style="background:none;border:none;cursor:pointer;color:var(--primary);font-size:1.2rem;"><ion-icon name="create-outline"></ion-icon></button>
                        <form action="{{ route('agents.destroy', $agent) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?')">
                            @csrf @method('DELETE')
                            <button type="submit" style="background:none;border:none;cursor:pointer;color:#ef4444;font-size:1.2rem;margin-left:0.5rem;"><ion-icon name="trash-outline"></ion-icon></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align: center; color: var(--text-muted); padding: 2rem;">No agents registered yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div id="addModal" class="modal" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index: 2000; align-items:center; justify-content:center;">
    <div class="glass-card" style="width: 100%; max-width: 500px; background: white; margin: auto;">
        <h3 style="margin-bottom: 1rem; margin-top: 0;">Register New Agent</h3>
        <form action="{{ route('agents.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 1rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Select User (Agent Role Only)</label>
                <select name="user_id" required style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
                    <option value="">Select User</option>
                    @foreach($availableUsers as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                    @endforeach
                </select>
                <p style="font-size: 0.7rem; color: var(--text-muted); margin-top: 0.25rem;">Only users with 'agent' role who are not already registered appear here.</p>
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Region</label>
                <input type="text" name="region" placeholder="e.g. North America" style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Initial Rating</label>
                <select name="performance_rating" style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
                    <option value="A+">A+</option>
                    <option value="A">A</option>
                    <option value="B+">B+</option>
                    <option value="B">B</option>
                </select>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:1rem;">
                <button type="button" onclick="closeModal('addModal')" class="btn" style="background:#e5e7eb;">Cancel</button>
                <button type="submit" class="btn btn-primary">Register</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index: 2000; align-items:center; justify-content:center;">
    <div class="glass-card" style="width: 100%; max-width: 500px; background: white; margin: auto;">
        <h3 style="margin-bottom: 1rem; margin-top: 0;">Update Agent Status</h3>
        <form id="editForm" method="POST">
            @csrf @method('PUT')
            <div style="margin-bottom: 1rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Region</label>
                <input type="text" name="region" id="editRegion" style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Performance Rating</label>
                <select name="performance_rating" id="editRating" style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
                    <option value="A+">A+</option>
                    <option value="A">A</option>
                    <option value="B+">B+</option>
                    <option value="B">B</option>
                </select>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Total Commission Earned ($)</label>
                <input type="number" step="0.01" name="total_commission" id="editCommission" style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
            </div>
            <div style="display:flex; justify-content:flex-end; gap:1rem;">
                <button type="button" onclick="closeModal('editModal')" class="btn" style="background:#e5e7eb;">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Agent</button>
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
    function editAgent(id, region, rating, commission) {
        document.getElementById('editForm').action = "/agents/" + id;
        document.getElementById('editRegion').value = region;
        document.getElementById('editRating').value = rating;
        document.getElementById('editCommission').value = commission;
        openModal('editModal');
    }
</script>
@endpush
@endsection
