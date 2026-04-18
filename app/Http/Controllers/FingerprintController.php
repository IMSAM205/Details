<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Fingerprint;
use App\Models\Attendance;
use Illuminate\Http\Request;

class FingerprintController extends Controller
{
    public function index()
    {
        return view('fingerprint.monitor');
    }

    public function scan(Request $request)
    {
        $request->validate([
            'finger_id' => 'required|string'
        ]);

        $fingerprint = Fingerprint::with('employee.department', 'employee.role')
            ->where('finger_id', $request->finger_id)
            ->first();

        if (!$fingerprint) {
            return response()->json(['success' => false, 'message' => 'Fingerprint not recognized.'], 404);
        }

        $employee = $fingerprint->employee;

        // Auto mark attendance
        $today = date('Y-m-d');
        $attendance = Attendance::firstOrCreate(
            ['employee_id' => $employee->id, 'date' => $today],
            ['status' => 'present']
        );

        // Toggle check in / check out logic
        if (!$attendance->check_in) {
            $attendance->check_in = now()->format('H:i:s');
            $action = 'Checked In';
        } else {
            $attendance->check_out = now()->format('H:i:s');
            $action = 'Checked Out';
        }
        $attendance->save();

        return response()->json([
            'success' => true,
            'message' => 'Employee Match Found',
            'action' => $action,
            'employee' => [
                'name' => $employee->first_name . ' ' . $employee->last_name,
                'department' => $employee->department->name ?? 'N/A',
                'role' => $employee->role->name ?? 'N/A',
                'photo' => $employee->photo ? url('storage/'.$employee->photo) : null,
                'time' => now()->format('h:i A')
            ]
        ]);
    }
}
