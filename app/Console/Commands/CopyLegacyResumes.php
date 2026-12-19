<?php

namespace App\Console\Commands;

use App\Models\Admin\Career\CareerJobApplication;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class CopyLegacyResumes extends Command
{
    protected $signature = 'career:copy-resumes {--apply : Copy PDFs, verify their contents and update matching database rows}';

    protected $description = 'Check legacy CVs without modifying originals. Only --apply writes to the private disk.';

    public function handle(): int
    {
        $disk = Storage::disk('resumes');
        $eligible = $copied = $skipped = 0;
        $rows = CareerJobApplication::where('resume', 'like', 'admin/pdf/career/%')->lazyById(100);
        foreach ($rows as $row) {
            $source = CareerJobApplication::legacyResume($row->resume);
            if (! $source || ! is_readable($source) || mime_content_type($source) !== 'application/pdf') {
                $skipped++;

                continue;
            }

            $eligible++;
            if (! $this->option('apply')) {
                continue;
            }

            $destination = 'applications/'.Str::uuid().'.pdf';
            $stream = fopen($source, 'rb');
            try {
                $disk->put($destination, $stream);
                $digest = hash_file('sha256', $source);
                if (! $digest || $digest !== hash_file('sha256', $disk->path($destination))) {
                    $disk->delete($destination);
                    $skipped++;

                    continue;
                }
                $changed = CareerJobApplication::whereKey($row->id)->where('resume', $row->resume)
                    ->update(['resume' => $destination]);
                if (! $changed) {
                    $disk->delete($destination);
                    $skipped++;

                    continue;
                }
                $copied++;
            } catch (Throwable $exception) {
                // Keep the copy if the database outcome is uncertain.
                $this->error('Could not finish application #'.$row->id.'. Check storage and the database.');

                return self::FAILURE;
            } finally {
                if (is_resource($stream)) {
                    fclose($stream);
                }
            }
        }

        $this->info("Eligible PDFs {$eligible}, copied {$copied}, skipped {$skipped}. Original files unchanged.");

        return $skipped ? self::FAILURE : self::SUCCESS;
    }
}
