<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\Reminder;
use App\Models\Course;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        Log::info('User ID: ' . $userId);
        
        $tasks = Task::where('user_id', $userId)->get();
        Log::info('Tasks count: ' . $tasks->count());
        
        $projects = Project::where('user_id', $userId)->get();
        Log::info('Projects count: ' . $projects->count());
        
        $reminders = Reminder::where('user_id', $userId)->get();
        Log::info('Reminders count: ' . $reminders->count());
        
        $courses = Course::where('user_id', $userId)->get();
        Log::info('Courses count: ' . $courses->count());
        
        // Obtener actividades próximas (tareas, proyectos y recordatorios)
        $upcomingActivities = collect();
        
        // Agregar tareas pendientes con fecha válida
        foreach ($tasks->where('status', 'pending') as $task) {
            if ($task->due_date) {
                $task->type = 'task';
                $task->activity_date = $task->due_date;
                $upcomingActivities->push($task);
            }
        }
        
        // Agregar proyectos activos con fecha válida
        foreach ($projects->where('status', 'active') as $project) {
            if ($project->end_date) {
                $project->type = 'project';
                $project->activity_date = $project->end_date;
                $upcomingActivities->push($project);
            }
        }
        
        // Agregar recordatorios pendientes con fecha válida
        foreach ($reminders->where('status', 'pending') as $reminder) {
            if ($reminder->due_date) {
                $reminder->type = 'reminder';
                $reminder->activity_date = $reminder->due_date;
                $upcomingActivities->push($reminder);
            }
        }
        
        // Ordenar por fecha y tomar los primeros 5
        $upcomingActivities = $upcomingActivities->sortBy('activity_date')->take(5);

        return view('dashboard', compact(
            'tasks',
            'projects',
            'reminders',
            'courses',
            'upcomingActivities'
        ));
    }
} 