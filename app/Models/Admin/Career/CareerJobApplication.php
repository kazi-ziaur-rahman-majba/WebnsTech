<?php

namespace App\Models\Admin\Career;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CareerJobApplication extends Model
{
    protected $fillable = [
        'career_job_post_id', 'prefix_id', 'resume', 'full_name',
        'email', 'number', 'expected_salary', 'cover_letter',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $application) {
            $application->slug_job_application = Str::slug(implode('-', [
                $application->prefix_id, now()->format('Y-M-d'),
                $application->full_name, substr($application->number, -5),
            ]));
        });

        static::deleted(function (self $application) {
            $resume = $application->resume;
            if (! $resume) {
                return;
            }

            DB::afterCommit(function () use ($resume) {
                if (str_starts_with($resume, 'admin/pdf/career/')) {
                    $file = self::legacyResume($resume);
                    if ($file) {
                        unlink($file);
                    }
                } else {
                    Storage::disk('resumes')->delete($resume);
                }
            });
        });
    }

    public static function legacyResume(string $path): ?string
    {
        foreach ([public_path('admin/pdf/career'), base_path('admin/pdf/career')] as $directory) {
            $file = realpath($directory.DIRECTORY_SEPARATOR.basename($path));
            if ($file && dirname($file) === realpath($directory) && is_file($file)) {
                return $file;
            }
        }

        return null;
    }

    public function career_job_post()
    {
        return $this->belongsTo(CareerJobPost::class, 'career_job_post_id');
    }
}
