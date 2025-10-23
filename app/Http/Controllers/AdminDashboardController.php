<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Task;
use App\Models\Project;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index()
    {
        // Estadísticas generales del sistema
        $stats = [
            'total_users' => User::count(),
            'total_students' => User::where('role', 'student')->count(),
            'total_teachers' => User::where('role', 'teacher')->count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'total_tasks' => Task::count(),
            'total_projects' => Project::count(),
            'total_courses' => Course::count(),
            'pending_users' => User::where('status', 'pending')->count(),
        ];
        
        // Usuarios recientes
        $recentUsers = User::latest()->take(10)->get();
        
        // Usuarios pendientes de aprobación
        $pendingUsers = User::where('status', 'pending')->get();
        
        // Actividad reciente
        $recentTasks = Task::with('user')->latest()->take(5)->get();
        $recentProjects = Project::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentUsers',
            'pendingUsers',
            'recentTasks',
            'recentProjects'
        ));
    }
    
    public function users()
    {
        $users = User::with(['tasks', 'projects'])
            ->paginate(15);
            
        return view('admin.users', compact('users'));
    }
    
    public function teachers()
    {
        $teachers = User::where('role', 'teacher')
            ->with(['tasks', 'projects'])
            ->paginate(15);
            
        return view('admin.teachers', compact('teachers'));
    }
    
    public function assignRole(Request $request, $userId)
    {
        $request->validate([
            'role' => 'required|in:student,teacher,admin'
        ]);
        
        $user = User::findOrFail($userId);
        $user->update([
            'role' => $request->role,
            'status' => 'active'
        ]);
        
        return redirect()->back()->with('success', 'Rol asignado exitosamente.');
    }
    
    public function approveUser($userId)
    {
        $user = User::findOrFail($userId);
        $user->update(['status' => 'active']);
        
        return redirect()->back()->with('success', 'Usuario aprobado exitosamente.');
    }
    
    public function rejectUser($userId)
    {
        $user = User::findOrFail($userId);
        $user->update(['status' => 'rejected']);
        
        return redirect()->back()->with('success', 'Usuario rechazado.');
    }
    
    public function createTeacher()
    {
        return view('admin.create-teacher');
    }
    
    public function storeTeacher(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);
        
        User::create([
            'name' => $request->name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'teacher',
            'status' => 'active'
        ]);
        
        return redirect()->route('admin.teachers')
            ->with('success', 'Profesor creado exitosamente.');
    }
    
    public function assignments()
    {
        $assignments = \App\Models\TeacherStudentAssignment::with(['teacher', 'student', 'course'])
            ->paginate(15);
        $teachers = User::where('role', 'teacher')->get();
        $students = User::where('role', 'student')->get();
        
        return view('admin.assign-students', compact('assignments', 'teachers', 'students'));
    }
    
    public function storeAssignment(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required|exists:users,id',
            'student_id' => 'required|exists:users,id',
            'class_name' => 'nullable|string|max:255',
        ]);
        
        // Verificar que el profesor sea realmente un profesor
        $teacher = User::findOrFail($request->teacher_id);
        if ($teacher->role !== 'teacher') {
            return back()->with('error', 'El usuario seleccionado no es un profesor.');
        }
        
        // Verificar que el estudiante sea realmente un estudiante
        $student = User::findOrFail($request->student_id);
        if ($student->role !== 'student') {
            return back()->with('error', 'El usuario seleccionado no es un estudiante.');
        }
        
        // Verificar que no exista ya la asignación
        $existingAssignment = \App\Models\TeacherStudentAssignment::where([
            'teacher_id' => $request->teacher_id,
            'student_id' => $request->student_id,
        ])->first();
        
        if ($existingAssignment) {
            return back()->with('error', 'Esta asignación ya existe.');
        }
        
        \App\Models\TeacherStudentAssignment::create([
            'teacher_id' => $request->teacher_id,
            'student_id' => $request->student_id,
            'class_name' => $request->class_name,
            'status' => 'active',
        ]);
        
        return back()->with('success', 'Asignación creada exitosamente.');
    }
    
    public function toggleAssignment(\App\Models\TeacherStudentAssignment $assignment)
    {
        $assignment->update([
            'status' => $assignment->status === 'active' ? 'inactive' : 'active'
        ]);
        
        $status = $assignment->status === 'active' ? 'activada' : 'desactivada';
        return back()->with('success', "Asignación {$status} exitosamente.");
    }
    
    public function destroyAssignment(\App\Models\TeacherStudentAssignment $assignment)
    {
        $assignment->delete();
        return back()->with('success', 'Asignación eliminada exitosamente.');
    }
}
