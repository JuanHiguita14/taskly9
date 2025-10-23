<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TeacherDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:teacher']);
    }

    public function index()
    {
        $teacherId = auth()->id();
        
        // Obtener solo los estudiantes asignados a este profesor
        $students = auth()->user()->students()->wherePivot('status', 'active')->get();
        
        // Obtener tareas de estudiantes asignados (temporalmente sin teacher_id)
        $studentIds = $students->pluck('id');
        $allTasks = Task::with(['user', 'course'])
            ->whereIn('user_id', $studentIds)
            ->get();
            
        // Obtener proyectos de estudiantes asignados (temporalmente sin teacher_id)
        $allProjects = Project::with(['user', 'course'])
            ->whereIn('user_id', $studentIds)
            ->get();
        
        // Estadísticas generales
        $stats = [
            'total_students' => $students->count(),
            'total_tasks' => $allTasks->count(),
            'total_projects' => $allProjects->count(),
            'pending_tasks' => $allTasks->where('status', 'pending')->count(),
            'completed_tasks' => $allTasks->where('status', 'completed')->count(),
            'active_projects' => $allProjects->where('status', 'active')->count(),
            'completed_projects' => $allProjects->where('status', 'completed')->count(),
        ];
        
        // Tareas pendientes de calificación
        $tasksToGrade = $allTasks->where('status', 'completed')
            ->whereNull('grade')
            ->take(10);
            
        // Proyectos pendientes de calificación
        $projectsToGrade = $allProjects->where('status', 'completed')
            ->whereNull('grade')
            ->take(10);
        
        // Actividades recientes de estudiantes
        $recentActivities = collect();
        
        // Agregar tareas recientes
        foreach ($allTasks->take(5) as $task) {
            $task->type = 'task';
            $task->activity_date = $task->updated_at;
            $recentActivities->push($task);
        }
        
        // Agregar proyectos recientes
        foreach ($allProjects->take(5) as $project) {
            $project->type = 'project';
            $project->activity_date = $project->updated_at;
            $recentActivities->push($project);
        }
        
        $recentActivities = $recentActivities->sortByDesc('activity_date')->take(10);

        return view('teacher.dashboard', compact(
            'stats',
            'students',
            'tasksToGrade',
            'projectsToGrade',
            'recentActivities'
        ));
    }
    
    public function students()
    {
        $students = auth()->user()->students()
            ->wherePivot('status', 'active')
            ->with(['tasks', 'projects'])
            ->paginate(15);
            
        return view('teacher.students', compact('students'));
    }
    
    public function gradeTask(Request $request, $taskId)
    {
        $request->validate([
            'grade' => 'required|numeric|min:0|max:100',
            'feedback' => 'nullable|string|max:1000'
        ]);
        
        $task = Task::findOrFail($taskId);
        
        // Verificar que la tarea pertenece a un estudiante
        if ($task->user->role !== 'student') {
            return redirect()->back()->with('error', 'Solo se pueden calificar tareas de estudiantes.');
        }
        
        $task->update([
            'grade' => $request->grade,
            'feedback' => $request->feedback,
            'graded_at' => now(),
            'graded_by' => auth()->id()
        ]);
        
        return redirect()->back()->with('success', 'Tarea calificada exitosamente.');
    }
    
    public function gradeProject(Request $request, $projectId)
    {
        $request->validate([
            'grade' => 'required|numeric|min:0|max:100',
            'feedback' => 'nullable|string|max:1000'
        ]);
        
        $project = Project::findOrFail($projectId);
        
        // Verificar que el proyecto pertenece a un estudiante
        if ($project->user->role !== 'student') {
            return redirect()->back()->with('error', 'Solo se pueden calificar proyectos de estudiantes.');
        }
        
        $project->update([
            'grade' => $request->grade,
            'feedback' => $request->feedback,
            'graded_at' => now(),
            'graded_by' => auth()->id()
        ]);
        
        return redirect()->back()->with('success', 'Proyecto calificado exitosamente.');
    }
    
    public function tasks()
    {
        $students = auth()->user()->students()->wherePivot('status', 'active')->get();
        $studentIds = $students->pluck('id');
        
        $tasks = Task::with(['user', 'course'])
            ->whereIn('user_id', $studentIds)
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('teacher.tasks', compact('tasks', 'students'));
    }
    
    public function projects()
    {
        $students = auth()->user()->students()->wherePivot('status', 'active')->get();
        $studentIds = $students->pluck('id');
        
        $projects = Project::with(['user', 'course'])
            ->whereIn('user_id', $studentIds)
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('teacher.projects', compact('projects', 'students'));
    }
    
    public function grades()
    {
        $students = auth()->user()->students()->wherePivot('status', 'active')->get();
        $studentIds = $students->pluck('id');
        
        $gradedTasks = Task::with(['user', 'course'])
            ->whereIn('user_id', $studentIds)
            ->whereNotNull('grade')
            ->where('graded_by', auth()->id())
            ->paginate(15);
            
        $gradedProjects = Project::with(['user', 'course'])
            ->whereIn('user_id', $studentIds)
            ->whereNotNull('grade')
            ->where('graded_by', auth()->id())
            ->paginate(15);
            
        return view('teacher.grades', compact('gradedTasks', 'gradedProjects'));
    }
    
    public function analytics()
    {
        $students = auth()->user()->students()->wherePivot('status', 'active')->get();
        $studentIds = $students->pluck('id');
        
        $analytics = [
            'total_students' => $students->count(),
            'total_tasks' => Task::whereIn('user_id', $studentIds)->count(),
            'total_projects' => Project::whereIn('user_id', $studentIds)->count(),
            'graded_tasks' => Task::whereIn('user_id', $studentIds)->whereNotNull('grade')->count(),
            'graded_projects' => Project::whereIn('user_id', $studentIds)->whereNotNull('grade')->count(),
            'average_grade' => Task::whereIn('user_id', $studentIds)->whereNotNull('grade')->avg('grade') ?? 0,
        ];
        
        return view('teacher.analytics', compact('analytics', 'students'));
    }
    
    public function assignStudents()
    {
        $assignments = \App\Models\TeacherStudentAssignment::where('teacher_id', auth()->id())
            ->where('status', 'active')
            ->with('student')
            ->get();
            
        $assignedStudentIds = $assignments->pluck('student_id');
        $allStudents = User::where('role', 'student')
            ->whereNotIn('id', $assignedStudentIds)
            ->get();
            
        return view('teacher.assign-students', compact('assignments', 'allStudents'));
    }
    
    public function storeStudentAssignment(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'class_name' => 'nullable|string|max:255',
        ]);
        
        // Verificar que el estudiante sea realmente un estudiante
        $student = User::findOrFail($request->student_id);
        if ($student->role !== 'student') {
            return back()->with('error', 'El usuario seleccionado no es un estudiante.');
        }
        
        // Verificar que no esté ya asignado a este profesor
        $existingAssignment = \App\Models\TeacherStudentAssignment::where([
            'teacher_id' => auth()->id(),
            'student_id' => $request->student_id,
        ])->first();
        
        if ($existingAssignment) {
            return back()->with('error', 'Este estudiante ya está asignado a tu clase.');
        }
        
        \App\Models\TeacherStudentAssignment::create([
            'teacher_id' => auth()->id(),
            'student_id' => $request->student_id,
            'class_name' => $request->class_name ?? 'Mi Clase',
            'status' => 'active',
        ]);
        
        return back()->with('success', 'Estudiante asignado exitosamente a tu clase.');
    }
    
    public function removeStudentAssignment(\App\Models\TeacherStudentAssignment $assignment)
    {
        // Verificar que la asignación pertenece al profesor actual
        if ($assignment->teacher_id !== auth()->id()) {
            return back()->with('error', 'No tienes permisos para realizar esta acción.');
        }
        
        $assignment->delete();
        return back()->with('success', 'Estudiante removido de tu clase exitosamente.');
    }
    
    public function updateClassName(Request $request, \App\Models\TeacherStudentAssignment $assignment)
    {
        // Verificar que la asignación pertenece al profesor actual
        if ($assignment->teacher_id !== auth()->id()) {
            return back()->with('error', 'No tienes permisos para realizar esta acción.');
        }
        
        $request->validate([
            'class_name' => 'required|string|max:255',
        ]);
        
        $assignment->update([
            'class_name' => $request->class_name,
        ]);
        
        return back()->with('success', 'Nombre de clase actualizado exitosamente.');
    }
    
    public function createTask()
    {
        $students = auth()->user()->students()->wherePivot('status', 'active')->get();
        $courses = Course::all();
        return view('teacher.create-task', compact('students', 'courses'));
    }
    
    public function storeTask(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:task,exam,project,reading',
            'due_date' => 'required|date|after:now',
            'priority' => 'required|in:low,medium,high',
        ]);
        
        // Verificar que el estudiante esté asignado a este profesor
        $assignment = \App\Models\TeacherStudentAssignment::where([
            'teacher_id' => auth()->id(),
            'student_id' => $request->student_id,
            'status' => 'active'
        ])->first();
        
        if (!$assignment) {
            return back()->with('error', 'No tienes permisos para asignar tareas a este estudiante.');
        }
        
        Task::create([
            'user_id' => $request->student_id,
            'course_id' => $request->course_id,
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'start_date' => now(),
            'due_date' => $request->due_date,
            'priority' => $request->priority,
            'status' => 'pending',
        ]);
        
        return redirect()->route('teacher.tasks')->with('success', 'Tarea asignada exitosamente.');
    }
    
    public function createProject()
    {
        $students = auth()->user()->students()->wherePivot('status', 'active')->get();
        $courses = Course::all();
        return view('teacher.create-project', compact('students', 'courses'));
    }
    
    public function storeProject(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'end_date' => 'required|date|after:now',
            'priority' => 'required|in:low,medium,high',
        ]);
        
        // Verificar que el estudiante esté asignado a este profesor
        $assignment = \App\Models\TeacherStudentAssignment::where([
            'teacher_id' => auth()->id(),
            'student_id' => $request->student_id,
            'status' => 'active'
        ])->first();
        
        if (!$assignment) {
            return back()->with('error', 'No tienes permisos para asignar proyectos a este estudiante.');
        }
        
        Project::create([
            'user_id' => $request->student_id,
            'course_id' => $request->course_id,
            'name' => $request->name,
            'description' => $request->description,
            'start_date' => now(),
            'end_date' => $request->end_date,
            'priority' => $request->priority,
            'status' => 'active',
            'progress' => 0,
        ]);
        
        return redirect()->route('teacher.projects')->with('success', 'Proyecto asignado exitosamente.');
    }
}
