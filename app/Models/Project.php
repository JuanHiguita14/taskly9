<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'teacher_id',
        'course_id',
        'name',
        'description',
        'start_date',
        'end_date',
        'status',
        'progress',
        'priority',
        'reminder',
        'reminder_days',
        'reminder_time',
        'grade',
        'feedback',
        'graded_at',
        'graded_by'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'progress' => 'integer',
        'reminder' => 'boolean',
        'graded_at' => 'datetime',
        'grade' => 'decimal:2'
    ];

    /**
     * Obtiene el usuario propietario del proyecto.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Obtiene el curso al que pertenece el proyecto.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Obtiene el profesor que supervisa el proyecto.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Obtiene las etiquetas asociadas al proyecto.
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    /**
     * Obtiene el profesor que calificó el proyecto.
     */
    public function grader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'graded_by');
    }

    /**
     * Verifica si el proyecto está vencido.
     */
    public function isOverdue(): bool
    {
        return $this->end_date->isPast() && $this->status !== 'completed';
    }

    /**
     * Verifica si el proyecto está activo.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Verifica si el proyecto está completado.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Actualiza el progreso del proyecto.
     */
    public function updateProgress(int $progress): void
    {
        $this->progress = max(0, min(100, $progress));
        
        if ($this->progress === 100) {
            $this->status = 'completed';
        }
        
        $this->save();
    }
} 