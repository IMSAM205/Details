<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\User;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    public function index()
    {
        $agents = Agent::with('user')->get();
        $availableUsers = User::where('role', 'agent')->whereDoesntHave('agent')->get();
        return view('agents.index', compact('agents', 'availableUsers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id|unique:agents,user_id',
            'region' => 'nullable|string|max:255',
            'performance_rating' => 'required|string|max:10',
        ]);

        Agent::create($request->all());

        return redirect()->route('agents.index')->with('success', 'Agent registered successfully.');
    }

    public function update(Request $request, Agent $agent)
    {
        $request->validate([
            'region' => 'nullable|string|max:255',
            'performance_rating' => 'required|string|max:10',
            'total_commission' => 'required|numeric|min:0',
        ]);

        $agent->update($request->all());

        return redirect()->route('agents.index')->with('success', 'Agent updated successfully.');
    }

    public function destroy(Agent $agent)
    {
        $agent->delete();
        return redirect()->route('agents.index')->with('success', 'Agent removed successfully.');
    }
}
