<?php

namespace App\Models;

use Database\Factories\AttendanceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

#[Fillable(['employee_id', 'attendance_date', 'check_in', 'check_out'])]
class Attendance extends Model
{
    /** @use HasFactory<AttendanceFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'check_in' => 'datetime',
            'check_out' => 'datetime',
        ];
    }

    protected function attendanceDate(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Carbon::parse($value)->startOfDay() : null,
            set: fn ($value) => $value === null
                ? null
                : ($value instanceof \DateTimeInterface
                    ? $value->format('Y-m-d')
                    : Carbon::parse($value)->format('Y-m-d')),
        );
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function scopeForDate(Builder $query, $date): Builder
    {
        return $query->where('attendance_date', $date->toDateString());
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['start_date'] ?? null, fn (Builder $q, $date) => $q->whereDate('attendance_date', '>=', $date))
            ->when($filters['end_date'] ?? null, fn (Builder $q, $date) => $q->whereDate('attendance_date', '<=', $date))
            ->when($filters['site_id'] ?? null, fn (Builder $q, $siteId) => $q->whereHas(
                'employee', fn (Builder $employee) => $employee->where('site_id', $siteId)
            ));
    }

    public function getStatusLabelAttribute(): string
    {
        return match (true) {
            $this->check_in !== null && $this->check_out !== null => 'Selesai',
            $this->check_in !== null => 'Sudah Masuk',
            default => 'Belum Absen',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match (true) {
            $this->check_in !== null && $this->check_out !== null => 'success',
            $this->check_in !== null => 'warning',
            default => 'secondary',
        };
    }
}
