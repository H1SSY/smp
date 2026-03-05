<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Stage;
use App\Models\Customer;
use App\Models\Performer;
use App\Models\Status;
use Illuminate\Http\Request;


class ProjectController extends Controller
{

    public function create(Request $request)
    {
        $customers = Customer::all();
        $performers = Performer::all();
        return view('project.create' , compact('customers', 'performers'));
    }
    public function main(Request $request)
    {

        
        return view('index');
    }
    // READ - Получить все проекты
    public function index(Request $request)
    {

        $projects = Project::all();
        return view('project.index', compact('projects'));
    }

    // CREATE - Создать новый проект
    public function store(Request $request)
    {
        
        $validated = $request->validate([
            'name' => 'required|max:255',
            'customer_id' => 'required|exists:customers,id',
            'performer_id' => 'required|exists:performers,id',
            'budget' => 'nullable|numeric|min:0',
        ]);
        $project = Project::create($validated);
        
        return redirect()->route('index');
    }

    // READ - Получить конкретный проект
    public function show(Project $project)
    {
        return response()->json(
            $project->load(['customer', 'stage', 'status', 'finances'])
        );
    }

    // UPDATE - Обновить проект
    public function update(Request $request, Project $project)
    {
        

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            //'description' => 'nullable|string',
            'customer_id' => 'sometimes|required|exists:customers,id',
            'stage_id' => 'sometimes|required|exists:stages,id',
            'status_id' => 'sometimes|required|exists:statuses,id',
            'budget' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'deadline' => 'nullable|date',
        ]);

        $project->update($validated);
        
        return response()->json([
            'message' => 'Project updated successfully',
            'data' => $project->fresh()->load(['customer', 'stage', 'status'])
        ]);
    }

    // DELETE - Удалить проект
    public function destroy(Project $project)
    {
        $project->delete();
        
        return response()->json([
            'message' => 'Project deleted successfully'
        ]);
    }

    // Дополнительные методы
    public function getProjectFinances(Project $project)
    {
        return response()->json($project->finances);
    }

    public function changeStatus(Request $request, Project $project)
    {
        $request->validate([
            'status_id' => 'required|exists:statuses,id'
        ]);
        
        $project->update(['status_id' => $request->status_id]);
        
        return response()->json([
            'message' => 'Project status updated',
            'data' => $project->fresh()->load('status')
        ]);
    }
}