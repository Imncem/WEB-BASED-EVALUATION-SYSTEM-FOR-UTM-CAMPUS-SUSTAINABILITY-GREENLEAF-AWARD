<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'role',
        'evaluator_id',
        'is_available',
        'max_assignments',
        'current_assignments',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_available' => 'boolean',
            'max_assignments' => 'integer',
            'current_assignments' => 'integer',
        ];
    }

    public function roleValue(): ?string
    {
        return $this->role instanceof UserRole ? $this->role->value : $this->role;
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    public function evaluations()
    {
        return $this->hasMany(EvaluationScore::class, 'evaluator_id');
    }

    public function assignmentsAsEvaluator()
    {
        return $this->hasMany(SubmissionEvaluatorAssignment::class, 'evaluator_id');
    }

    public function assignmentsCreated()
    {
        return $this->hasMany(SubmissionEvaluatorAssignment::class, 'assigned_by');
    }

    public function submissionEvaluations()
    {
        return $this->hasMany(SubmissionEvaluation::class, 'evaluator_id');
    }

    public function hasRole(UserRole|string $roleName): bool
    {
        $role = $this->roleValue();
        $expected = $roleName instanceof UserRole ? $roleName->value : strtolower($roleName);

        return $role === $expected;
    }

    public function canTakeAssignment(): bool
    {
        if (!$this->hasRole(UserRole::Evaluator)) {
            return false;
        }

        if (!$this->is_available) {
            return false;
        }

        return (int) $this->current_assignments < (int) $this->max_assignments;
    }
}
