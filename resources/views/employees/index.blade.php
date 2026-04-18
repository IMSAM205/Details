@extends('layouts.app')

@section('title', 'Employees')

@section('content')
<div class="page-header">
    <h1 class="page-title">Employees</h1>
    <a href="{{ route('employees.create') }}" class="btn btn-primary">
        <ion-icon name="person-add-outline"></ion-icon> Add Employee
    </a>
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
                    <th>Emp ID</th>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                <tr>
                    <td>#{{ str_pad($emp->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            @if($emp->photo)
                                <img src="{{ asset('storage/'.$emp->photo) }}" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover;">
                            @else
                                <div style="width: 32px; height: 32px; border-radius: 50%; background: var(--gradient-1); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: bold;">
                                    {{ substr($emp->first_name, 0, 1) }}{{ substr($emp->last_name, 0, 1) }}
                                </div>
                            @endif
                            {{ $emp->first_name }} {{ $emp->last_name }}
                        </div>
                    </td>
                    <td>{{ $emp->department->name ?? 'N/A' }}</td>
                    <td>{{ $emp->role->name ?? 'N/A' }}</td>
                    <td><span class="status-badge status-{{ strtolower($emp->status) }}">{{ ucfirst($emp->status) }}</span></td>
                    <td>
                        <a href="{{ route('employees.show', $emp) }}" style="color:var(--text-muted); font-size:1.2rem; margin-right:0.5rem;"><ion-icon name="eye-outline"></ion-icon></a>
                        <a href="{{ route('employees.edit', $emp) }}" style="color:var(--primary); font-size:1.2rem; margin-right:0.5rem;"><ion-icon name="create-outline"></ion-icon></a>
                        <form action="{{ route('employees.destroy', $emp) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this employee?')">
                            @csrf @method('DELETE')
                            <button type="submit" style="background:none;border:none;cursor:pointer;color:#ef4444;font-size:1.2rem;"><ion-icon name="trash-outline"></ion-icon></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align: center; color: var(--text-muted); padding: 2rem;">No employees found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
