<?php

namespace App\Http\Controllers;

use App\Models\DataEntry;
use Illuminate\Http\Request;

class DataEntryController extends Controller
{
    public function index()
    {
        $entries = DataEntry::with('user')->latest()->get();
        return view('data-entries.index', compact('entries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'record_type' => 'required|string|max:255',
            'data_payload' => 'required|string', // We'll expect JSON string from form and cast in model
        ]);

        $payload = json_decode($request->data_payload, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return back()->withErrors(['data_payload' => 'Invalid JSON format.'])->withInput();
        }

        DataEntry::create([
            'user_id' => auth()->id(),
            'record_type' => $request->record_type,
            'data_payload' => $payload,
            'status' => 'pending'
        ]);

        return redirect()->route('data-entries.index')->with('success', 'Data entry record saved for review.');
    }

    public function update(Request $request, DataEntry $dataEntry)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected'
        ]);

        $dataEntry->update(['status' => $request->status]);

        return redirect()->route('data-entries.index')->with('success', 'Entry status updated.');
    }

    public function destroy(DataEntry $dataEntry)
    {
        $dataEntry->delete();
        return redirect()->route('data-entries.index')->with('success', 'Data record removed.');
    }
}
