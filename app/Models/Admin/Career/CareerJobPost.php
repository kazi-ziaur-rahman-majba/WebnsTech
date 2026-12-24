<?php

namespace App\Models\Admin\Career;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CareerJobPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'career_department_id', 'career_designation_id', 'prefix_id', 'job_title',
        'job_type', 'vacancy', 'experience', 'location', 'salary', 'job_description',
        'deadline', 'video_url', 'image', 'status',
    ];

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', 'Publish')
            ->where('deadline', '>=', now('Asia/Dhaka')->toDateString());
    }

    public function youtubeId(): ?string
    {
        $url = parse_url($this->video_url ?? '');
        $host = strtolower($url['host'] ?? '');
        $path = trim($url['path'] ?? '', '/');
        parse_str($url['query'] ?? '', $query);

        $id = match ($host) {
            'youtu.be' => $path,
            'youtube.com', 'www.youtube.com', 'm.youtube.com', 'www.youtube-nocookie.com' => $path === 'watch' ? ($query['v'] ?? '') : preg_replace('~^(embed|shorts|live)/~', '', $path),
            default => '',
        };

        return is_string($id) && preg_match('/^[\w-]{11}$/D', $id) ? $id : null;
    }

    protected static function booted(): void
    {
        static::saving(function (self $job) {
            if (! $job->isDirty('job_title') && filled($job->slug_job_title)) {
                return;
            }

            $base = substr(Str::slug($job->job_title), 0, 230) ?: 'job';
            $slug = $base;
            $suffix = 2;
            $others = self::query()->when($job->exists, fn ($query) => $query->whereKeyNot($job->getKey()));

            while ((clone $others)->where('slug_job_title', $slug)->exists()) {
                $slug = $base.'-'.$suffix++;
            }

            $job->slug_job_title = $slug;
        });
    }

    public static function deleteJobPost($id): void
    {
        $job = self::findOrFail($id);
        foreach ($job->career_job_applications as $application) {
            $application->delete();
        }
        if ($job->image && is_file(public_path($job->image))) {
            unlink(public_path($job->image));
        }
        $job->delete();
    }

    public function career_department()
    {
        return $this->belongsTo(CareerDepartment::class, 'career_department_id');
    }

    public function career_designation()
    {
        return $this->belongsTo(CareerDesignation::class, 'career_designation_id');
    }

    public function career_job_applications()
    {
        return $this->hasMany(CareerJobApplication::class, 'career_job_post_id');
    }
}
