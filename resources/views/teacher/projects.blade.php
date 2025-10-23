@extends('layouts.teacher')

@section('title', 'Calificar Proyectos')
@section('page-title', 'Calificar Proyectos')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Proyectos Pendientes de Calificación</h2>
        <div class="text-sm text-gray-500 dark:text-gray-400">
            Total: {{ $projects->total() }} proyectos
        </div>
    </div>
</div>

<div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-medium text-gray-900 dark:text-white">Lista de Proyectos</h3>
    </div>
    
    <div class="divide-y divide-gray-200 dark:divide-gray-700">
        @forelse($projects as $project)
        <div class="p-6 hover:bg-gray-50 dark:hover:bg-gray-700 transition-all duration-200">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-2">
                        <h4 class="text-lg font-medium text-gray-900 dark:text-white">{{ $project->name }}</h4>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                            Completado
                        </span>
                    </div>
                    
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">{{ $project->description }}</p>
                    
                    <div class="flex items-center space-x-4 text-sm text-gray-500 dark:text-gray-400">
                        <div class="flex items-center">
                            <i class="fas fa-user mr-1"></i>
                            <span>{{ $project->user->name }} {{ $project->user->last_name }}</span>
                        </div>
                        @if($project->course)
                        <div class="flex items-center">
                            <i class="fas fa-book mr-1"></i>
                            <span>{{ $project->course->name }}</span>
                        </div>
                        @endif
                        <div class="flex items-center">
                            <i class="fas fa-calendar mr-1"></i>
                            <span>Completado: {{ $project->updated_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-percentage mr-1"></i>
                            <span>Progreso: {{ $project->progress }}%</span>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center space-x-2">
                    <button onclick="openGradeModal('project', {{ $project->id }}, '{{ $project->name }}')" 
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                        <i class="fas fa-graduation-cap mr-1"></i> Calificar
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="p-6 text-center text-gray-500 dark:text-gray-400">
            <i class="fas fa-check-circle text-4xl mb-2"></i>
            <p class="text-lg font-medium">No hay proyectos pendientes de calificación</p>
            <p class="text-sm">Todos los proyectos completados han sido calificados</p>
        </div>
        @endforelse
    </div>
    
    @if($projects->hasPages())
    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
        {{ $projects->links() }}
    </div>
    @endif
</div>

<!-- Grade Modal -->
<div id="gradeModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white" id="modalTitle">Calificar Proyecto</h3>
                <button onclick="closeGradeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="gradeForm" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="grade" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Calificación (0-100)
                    </label>
                    <input type="number" id="grade" name="grade" min="0" max="100" step="0.01" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
                
                <div class="mb-4">
                    <label for="feedback" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Comentarios (opcional)
                    </label>
                    <textarea id="feedback" name="feedback" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeGradeModal()"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 dark:bg-gray-600 dark:text-gray-300 dark:hover:bg-gray-500">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                        Calificar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openGradeModal(type, id, title) {
    document.getElementById('modalTitle').textContent = `Calificar Proyecto: ${title}`;
    document.getElementById('gradeForm').action = `/teacher/projects/${id}/grade`;
    document.getElementById('gradeModal').classList.remove('hidden');
}

function closeGradeModal() {
    document.getElementById('gradeModal').classList.add('hidden');
    document.getElementById('gradeForm').reset();
}
</script>
@endsection
