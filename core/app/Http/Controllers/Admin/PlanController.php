<?php

namespace App\Http\Controllers\Admin;

use App\Models\Plan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PlanController extends Controller
{
    public function index() 
    {
        $pageTitle = "Plans"; 
        $plans     = Plan::orderBy('price')->searchable(['name'])->get();
        return view('admin.plan.index', compact('pageTitle', 'plans'));
    }

    public function store(Request $request, $id = 0)
    {
        $request->validate([
            'name'     => 'required',
            'price'    => 'required|numeric|min:0',
            'ref_com'  => 'required|numeric|min:0',
            'tree_com' => 'required|numeric|min:0',
            'pairing_com' => 'required|numeric|min:0',

            'cash_back' => 'required|numeric|min:0',
            'pairing_per_day' => 'required|numeric|min:0',
        ]);

        if (!$id) {
            $notification = 'Plan added successfully';
            $plan         = new Plan();
        } else {
            $notification = 'Plan updated successfully';
            $plan         = Plan::findOrFail($id);
        }

        $plan->name     = $request->name;
        $plan->price    = $request->price;
        $plan->bv       = 0;//$request->bv;
        $plan->ref_com  = $request->ref_com;
        $plan->tree_com = $request->tree_com;
        $plan->pairing_com = $request->pairing_com;
        $plan->cash_back = $request->cash_back;
        $plan->pairing_per_day = $request->pairing_per_day;
        
        $plan->save();

        $notify[] = ['success', $notification];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        return Plan::changeStatus($id);
    }
}
