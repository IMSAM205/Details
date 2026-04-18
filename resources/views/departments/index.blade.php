@extends('layouts.app')

@section('title', 'Departments')

@section('content')
<div class="page-header">
    <h1 class="page-title">Departments</h1>
    <button onclick="openModal('addModal')" class="btn btn-primary">
        <ion-icon name="add-outline"></ion-icon> Add Department
    </button>
</div>

@if(session('success'))
<div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
    {{ session('success') }}
</div>
@endif
@if($errors->any())
<div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="glass-card">
    <div class="table-responsive">
        <table class="standard-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Department Name</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($departments as $dept)
                <tr>
                    <td>#{{ $dept->id }}</td>
                    <td>{{ $dept->name }}</td>
                    <td><span class="status-badge status-{{ $dept->status }}">{{ ucfirst($dept->status) }}</span></td>
                    <td>
                        <button onclick="editDept({{ $dept->id }}, '{{ addslashes($dept->name) }}', '{{ $dept->status }}')" style="background:none;border:none;cursor:pointer;color:var(--primary);font-size:1.2rem;"><ion-icon name="create-outline"></ion-icon></button>
                        <form action="{{ route('departments.destroy', $dept) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this department?')">
                            @csrf @method('DELETE')
                            <button type="submit" style="background:none;border:none;cursor:pointer;color:#ef4444;font-size:1.2rem;margin-left:0.5rem;"><ion-icon name="trash-outline"></ion-icon></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align: center; color: var(--text-muted); padding: 2rem;">No departments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div id="addModal" class="modal" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index: 2000; align-items:center; justify-content:center;">
    <div class="glass-card" style="width: 100%; max-width: 500px; background: white; margin: auto;">
        <h3 style="margin-bottom: 1rem; margin-top: 0;">Add Department</h3>
        <form action="{{ route('departments.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 1rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Name</label>
                <input type="text" name="name" required style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Status</label>
                <select name="status" style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:1rem;">
                <button type="button" onclick="closeModal('addModal')" class="btn" style="background:#e5e7eb;">Cancel</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index: 2000; align-items:center; justify-content:center;">
    <div class="glass-card" style="width: 100%; max-width: 500px; background: white; margin: auto;">
        <h3 style="margin-bottom: 1rem; margin-top: 0;">Edit Department</h3>
        <form id="editForm" method="POST">
            @csrf @method('PUT')
            <div style="margin-bottom: 1rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Name</label>
                <input type="text" name="name" id="editName" required style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Status</label>
                <select name="status" id="editStatus" style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:1rem;">
                <button type="button" onclick="closeModal('editModal')" class="btn" style="background:#e5e7eb;">Cancel</button>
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
    function editDept(id, name, status) {
        document.getElementById('editForm').action = "/departments/" + id;
        document.getElementById('editName').value = name;
        document.getElementById('editStatus').value = status;
        openModal('editModal');
    }
</script>
@endpush
@endsection
