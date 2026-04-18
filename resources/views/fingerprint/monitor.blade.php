@extends('layouts.app')

@section('title', 'Fingerprint Monitor')

@section('content')
<div class="page-header">
    <h1 class="page-title">Live Biometric Monitor</h1>
</div>

<div class="dashboard-tables">
    <div class="glass-card" style="display:flex; flex-direction:column; align-items:center; justify-content:center; min-height:400px; text-align:center;">
        <div id="statusIcon" style="font-size: 6rem; color: var(--primary); margin-bottom: 1rem; animation: pulse 2s infinite;">
            <ion-icon name="finger-print"></ion-icon>
        </div>
        <h2 id="statusMessage" style="margin-bottom: 0.5rem;">Waiting for scan...</h2>
        <p id="statusSubMessage" style="color: var(--text-muted);">Please place your finger on the scanner.</p>
        
        <!-- Simulation form -->
        <div style="margin-top: 3rem; padding: 1rem; border: 1px dashed var(--glass-border); border-radius: 12px;">
            <p style="font-size: 0.75rem; text-transform:uppercase; color:var(--text-muted); margin-bottom:0.5rem;">Simulator (API Test)</p>
            <input type="text" id="simFingerId" placeholder="Enter finger_id (e.g. FINGER123)" style="padding:0.5rem; border-radius:6px; border:1px solid #ccc;">
            <button onclick="simulateScan()" class="btn btn-primary" style="padding:0.5rem 1rem;">Simulate Scan</button>
        </div>
    </div>

    <div class="glass-card" id="employeeCard" style="opacity: 0.5; transition: opacity 0.3s; display:flex; flex-direction:column; align-items:center; padding: 2rem;">
        <div style="width: 120px; height: 120px; border-radius: 50%; background: #e5e7eb; margin-bottom: 1.5rem; overflow: hidden; display:flex; align-items:center; justify-content:center;">
            <ion-icon name="person" style="font-size: 4rem; color: #9ca3af;"></ion-icon>
        </div>
        <h3 id="empName" style="margin: 0 0 0.5rem 0; font-size: 1.5rem;">---</h3>
        <p id="empDept" style="margin: 0; color: var(--text-muted);">Department: ---</p>
        <p id="empRole" style="margin: 0 0 1.5rem 0; color: var(--text-muted);">Role: ---</p>
        <div id="actionBadge" class="status-badge" style="display:none; background: #dcfce7; color: #166534; font-size: 1rem; padding: 0.5rem 1rem;"></div>
        <p id="actionTime" style="margin-top: 1rem; font-weight: bold; color: var(--primary);"></p>
    </div>
</div>

<style>
    @keyframes pulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.1); opacity: 0.8; }
        100% { transform: scale(1); opacity: 1; }
    }
</style>

@push('scripts')
<script>
    async function simulateScan() {
        const fingerId = document.getElementById('simFingerId').value;
        if(!fingerId) return alert('Enter a finger_id to simulate.');

        const statusIcon = document.getElementById('statusIcon');
        const statusMessage = document.getElementById('statusMessage');
        const statusSub = document.getElementById('statusSubMessage');

        statusIcon.style.color = '#f5af19';
        statusIcon.style.animation = 'spin 1s infinite linear';
        statusMessage.textContent = 'Scanning...';
        statusSub.textContent = 'Verifying biometric signature, please wait.';

        try {
            const response = await fetch('/api/fingerprint/scan', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ finger_id: fingerId })
            });

            const data = await response.json();

            if(response.ok && data.success) {
                // Success UI
                statusIcon.innerHTML = '<ion-icon name="checkmark-circle"></ion-icon>';
                statusIcon.style.color = '#10b981';
                statusIcon.style.animation = 'none';
                statusMessage.textContent = 'Employee found';
                statusSub.textContent = 'Hardware verification successful.';

                // Update right card
                const card = document.getElementById('employeeCard');
                card.style.opacity = '1';
                document.getElementById('empName').textContent = data.employee.name;
                document.getElementById('empDept').textContent = data.employee.department;
                document.getElementById('empRole').textContent = data.employee.role;

                const badge = document.getElementById('actionBadge');
                badge.style.display = 'inline-block';
                badge.textContent = data.action;

                document.getElementById('actionTime').textContent = data.employee.time;

            } else {
                throw new Error(data.message || 'Unknown error');
            }
        } catch (error) {
            statusIcon.innerHTML = '<ion-icon name="close-circle"></ion-icon>';
            statusIcon.style.color = '#ef4444';
            statusIcon.style.animation = 'none';
            statusMessage.textContent = 'Unrecognized';
            statusSub.textContent = error.message;
        }

        // Reset after 4 seconds
        setTimeout(() => {
            statusIcon.innerHTML = '<ion-icon name="finger-print"></ion-icon>';
            statusIcon.style.color = 'var(--primary)';
            statusIcon.style.animation = 'pulse 2s infinite';
            statusMessage.textContent = 'Waiting for scan...';
            statusSub.textContent = 'Please place your finger on the scanner.';
        }, 4000);
    }
</script>
@endpush
@endsection
