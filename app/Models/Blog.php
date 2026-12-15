<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory;

    protected $table = 'blogs';

    protected $fillable = [
        'blog_category_id',
        'user_id',
        'title',
        'slug',
        'image',
        'short_description',
        'description',
        'tags',
        'views',
        'status',
        'is_featured',
        'published_at',
    ];

    protected $casts = [
        'status' => 'integer',
        'views' => 'integer',
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tagItems()
    {
        return $this->belongsToMany(BlogTag::class, 'blog_blog_tag', 'blog_id', 'blog_tag_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 1);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }
        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }
        return asset('upload/blogs/' . $this->image);
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        if ($baseSlug === '') {
            $baseSlug = trim(preg_replace('/[^\p{L}\p{N}]+/u', '-', mb_strtolower($title, 'UTF-8')), '-');
        }
        if ($baseSlug === '') {
            $baseSlug = 'blog-' . time();
        }

        $slug = $baseSlug;
        $counter = 1;
        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Sync comma-separated tags into blog_tags & pivot table.
     */
    public function syncTagsFromString(?string $rawTags): void
    {
        if (!$rawTags || trim($rawTags) === '') {
            $this->tagItems()->sync([]);
            return;
        }

        $tagNames = collect(explode(',', $rawTags))
            ->map(fn($t) => trim($t))
            ->filter(fn($t) => $t !== '')
            ->unique(fn($t) => mb_strtolower($t, 'UTF-8'));

        $tagIds = [];
        foreach ($tagNames as $name) {
            $slug = BlogTag::makeSlug($name);
            $tag = BlogTag::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );
            $tagIds[] = $tag->id;
        }

        $this->tagItems()->sync($tagIds);
    }
}
