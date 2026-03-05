<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Customer;
use App\Models\Performer;

class MainController extends Controller
{
    //
    public function index(Request $request){
        $customers = Customer::all();
        $performers = Performer::all();
        $projects = Project::with(['customer', 'performer'])->get();

        $totalBudget = $projects->sum(function($project) {
            return $project->budget;
        });
        
        return view('index', compact('performers', 'projects', 'customers', 'totalBudget'));
    }
}
