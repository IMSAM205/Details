@extends('layouts.app')

@section('title', 'Add Employee - Advanced Registration')

@section('content')
<div class="page-header">
    <h1 class="page-title">Advanced Employee Registration</h1>
    <a href="{{ route('employees.index') }}" class="btn" style="background:#e5e7eb;">
        <ion-icon name="arrow-back-outline"></ion-icon> Return to Directory
    </a>
</div>

<div class="glass-card" style="max-width: 1000px; margin: 0 auto; padding: 2rem;">
    <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <!-- SECTION 1: Personal Profile -->
        <h3 style="margin: 0 0 1.5rem 0; color: var(--primary); display: flex; align-items: center; gap: 0.5rem; border-bottom: 2px solid #f3f4f6; padding-bottom: 0.5rem;">
            <ion-icon name="person-circle-outline"></ion-icon> Personal Profile
        </h3>
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; margin-bottom: 3.5rem;">
            <div>
                <label style="display:block; margin-bottom:0.5rem; font-weight:600; font-size: 0.85rem;">First Name *</label>
                <input type="text" name="first_name" required value="{{ old('first_name') }}" style="width:100%; padding:0.75rem; border:1px solid #ddd; border-radius:8px;">
            </div>
            <div>
                <label style="display:block; margin-bottom:0.5rem; font-weight:600; font-size: 0.85rem;">Last Name *</label>
                <input type="text" name="last_name" required value="{{ old('last_name') }}" style="width:100%; padding:0.75rem; border:1px solid #ddd; border-radius:8px;">
            </div>
            <div>
                <label style="display:block; margin-bottom:0.5rem; font-weight:600; font-size: 0.85rem;">Email Address *</label>
                <input type="email" name="email" required value="{{ old('email') }}" style="width:100%; padding:0.75rem; border:1px solid #ddd; border-radius:8px;">
            </div>
            <div>
                <label style="display:block; margin-bottom:0.5rem; font-weight:600; font-size: 0.85rem;">Phone Number</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+1 (555) 000-0000" style="width:100%; padding:0.75rem; border:1px solid #ddd; border-radius:8px;">
            </div>
            <div>
                <label style="display:block; margin-bottom:0.5rem; font-weight:600; font-size: 0.85rem;">Gender *</label>
                <select name="gender" required style="width:100%; padding:0.75rem; border:1px solid #ddd; border-radius:8px; background: white;">
                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                    <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>
            <div>
                <label style="display:block; margin-bottom:0.5rem; font-weight:600; font-size: 0.85rem;">Date of Birth</label>
                <input type="date" name="dob" value="{{ old('dob') }}" style="width:100%; padding:0.75rem; border:1px solid #ddd; border-radius:8px;">
            </div>
        </div>

        <!-- SECTION 2: Employment Logistics -->
        <h3 style="margin: 0 0 1.5rem 0; color: var(--primary); display: flex; align-items: center; gap: 0.5rem; border-bottom: 2px solid #f3f4f6; padding-bottom: 0.5rem;">
            <ion-icon name="briefcase-outline"></ion-icon> Employment Logistics
        </h3>
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; margin-bottom: 3.5rem;">
            <div>
                <label style="display:block; margin-bottom:0.5rem; font-weight:600; font-size: 0.85rem;">Department *</label>
                <select name="department_id" required style="width:100%; padding:0.75rem; border:1px solid #ddd; border-radius:8px; background: white;">
                    <option value="">Select Department</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display:block; margin-bottom:0.5rem; font-weight:600; font-size: 0.85rem;">Role / Designation *</label>
                <select name="role_id" required style="width:100%; padding:0.75rem; border:1px solid #ddd; border-radius:8px; background: white;">
                    <option value="">Select Role</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display:block; margin-bottom:0.5rem; font-weight:600; font-size: 0.85rem;">Joining Date *</label>
                <input type="date" name="joining_date" required value="{{ old('joining_date', date('Y-m-d')) }}" style="width:100%; padding:0.75rem; border:1px solid #ddd; border-radius:8px;">
            </div>
            <div>
                <label style="display:block; margin-bottom:0.5rem; font-weight:600; font-size: 0.85rem;">Employment Status *</label>
                <select name="status" required style="width:100%; padding:0.75rem; border:1px solid #ddd; border-radius:8px; background: white;">
                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>On Leave / Inactive</option>
                </select>
            </div>
            <div style="grid-column: span 2;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:600; font-size: 0.85rem;">Profile Photo</label>
                <input type="file" name="photo" accept="image/*" style="width:100%; padding:0.65rem; border:1px solid #ddd; border-radius:8px; background: #fafafa;">
            </div>
        </div>

        <!-- SECTION 3: Compliance & Financials -->
        <h3 style="margin: 0 0 1.5rem 0; color: var(--primary); display: flex; align-items: center; gap: 0.5rem; border-bottom: 2px solid #f3f4f6; padding-bottom: 0.5rem;">
            <ion-icon name="shield-checkmark-outline"></ion-icon> Compliance & Financials
        </h3>
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 2rem; margin-bottom: 3rem;">
            <div>
                <label style="display:block; margin-bottom:0.5rem; font-weight:600; font-size: 0.85rem;">National ID / Passport Number</label>
                <input type="text" name="national_id" value="{{ old('national_id') }}" style="width:100%; padding:0.75rem; border:1px solid #ddd; border-radius:8px;">
            </div>
            <div>
                <label style="display:block; margin-bottom:0.5rem; font-weight:600; font-size: 0.85rem;">Bank Account Number</label>
                <input type="text" name="bank_account_number" value="{{ old('bank_account_number') }}" style="width:100%; padding:0.75rem; border:1px solid #ddd; border-radius:8px;">
            </div>
            <div style="grid-column: span 2;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:600; font-size: 0.85rem;">Full Residential Address</label>
                <textarea name="address" style="width:100%; padding:0.75rem; border:1px solid #ddd; border-radius:8px; height: 80px;">{{ old('address') }}</textarea>
            </div>
            <div style="grid-column: span 2;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:600; font-size: 0.85rem;">Emergency Contact (Name & Phone)</label>
                <input type="text" name="emergency_contact" value="{{ old('emergency_contact') }}" placeholder="e.g. Jane Doe - +1 (555) 999-8888" style="width:100%; padding:0.75rem; border:1px solid #ddd; border-radius:8px;">
            </div>
        </div>

        @if($errors->any())
        <div style="background: #fee2e2; border-left: 4px solid #ef4444; padding: 1rem; margin-bottom: 1.5rem; border-radius: 4px;">
            <ul style="margin: 0; padding-left: 1rem; color: #b91c1c;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div style="display: flex; justify-content: flex-end; gap: 1rem; border-top: 1px solid #f3f4f6; padding-top: 2rem;">
            <button type="reset" class="btn" style="background:#f3f4f6; color: #374151;">Reset Form</button>
            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2.5rem;">Register Employee</button>
        </div>
    </form>
</div>
@endsection
