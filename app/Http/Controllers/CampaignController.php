<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::latest()->get();
        return view('marketing.index', compact('campaigns'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:Email,SMS,Social Media,Direct Mail',
            'budget' => 'required|numeric|min:0',
            'target_audience_count' => 'required|integer|min:0',
        ]);

        Campaign::create($request->all());

        return redirect()->route('marketing.index')->with('success', 'Marketing campaign launched successfully.');
    }

    public function update(Request $request, Campaign $marketing)
    {
        $request->validate([
            'status' => 'required|in:draft,active,completed,paused'
        ]);

        $marketing->update(['status' => $request->status]);

        return redirect()->route('marketing.index')->with('success', 'Campaign status updated.');
    }

    public function destroy(Campaign $marketing)
    {
        $marketing->delete();
        return redirect()->route('marketing.index')->with('success', 'Campaign terminated.');
    }
}
