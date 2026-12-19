<?php

namespace App\Actions;

use App\Models\Admin\Blog\Blog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class SaveBlog
{
    public function execute(Blog $blog, array $fields, int $author): Blog
    {
        $existing = Blog::where('slug', $fields['slug']);
        if ($blog->exists) {
            $existing->whereKeyNot($blog->getKey());
        }
        if ($existing->exists()) {
            throw ValidationException::withMessages(['slug' => 'This blog URL is already in use.']);
        }

        $oldImage = $blog->image;
        $newImage = isset($fields['image']) ? $fields['image']->store('blogs', 'public') : null;
        if ($newImage === false) {
            throw ValidationException::withMessages(['image' => 'Unable to store the image.']);
        }

        $tags = $fields['tags'] ?? [];
        unset($fields['image'], $fields['tags']);

        try {
            DB::transaction(function () use ($blog, $author, $fields, $tags, $newImage) {
                $blog->fill($fields);
                $blog->user_id ??= $author;
                if ($newImage) {
                    $blog->image = 'storage/'.$newImage;
                }
                $blog->save();
                $blog->tags()->sync($tags);
            });
        } catch (Throwable $exception) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }
            throw $exception;
        }

        if ($oldImage && $newImage) {
            $this->removeImage($oldImage);
        }

        return $blog;
    }

    public function delete(Blog $blog): void
    {
        DB::transaction(function () use ($blog) {
            $blog->tags()->detach();
            $blog->delete();
        });
        $this->removeImage($blog->image);
    }

    private function removeImage(string $image): void
    {
        // Only remove files owned by the managed disk, never shared legacy assets.
        if (str_starts_with($image, 'storage/blogs/') && ! Blog::where('image', $image)->exists()) {
            Storage::disk('public')->delete(substr($image, strlen('storage/')));
        }
    }
}
