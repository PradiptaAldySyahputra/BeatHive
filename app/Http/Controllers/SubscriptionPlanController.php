<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;

class SubscriptionPlanController extends Controller {
    public function index() {
        $plans = SubscriptionPlan::all();
        return view('admin.index', compact('plans'));
    }

    public function create() {
        return view('admin.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:subscription_plans',
            'price' => 'required|numeric',
            'features' => 'nullable' // Input textarea
        ]);
        
        // Convert baris baru ke array JSON
        if($request->features) {
            $data['features'] = explode("\n", str_replace("\r", "", $request->features));
        }
        
        SubscriptionPlan::create($data);
        return redirect()->route('admin.index')->with('success', 'Plan created.');
    }

    public function edit(SubscriptionPlan $plan) {
        return view('admin.edit', compact('plan'));
    }

    public function update(Request $request, SubscriptionPlan $plan) {
        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'features' => 'nullable'
        ]);

        if($request->features) {
            $data['features'] = explode("\n", str_replace("\r", "", $request->features));
        }

        $plan->update($data);
        return redirect()->route('admin.index')->with('success', 'Plan updated.');
    }
}