<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BlogTag extends Model
{
    use HasFactory;

    protected $table = 'blog_tags';

    protected $fillable = [
        'name',
        'slug',
    ];

    public function blogs()
    {
        return $this->belongsToMany(Blog::class, 'blog_blog_tag', 'blog_tag_id', 'blog_id');
    }

    public function activeBlogs()
    {
        return $this->belongsToMany(Blog::class, 'blog_blog_tag', 'blog_tag_id', 'blog_id')
            ->where('blogs.status', 1);
    }

    public static function makeSlug(string $name): string
    {
        $slug = Str::slug($name);
        if ($slug === '') {
            $slug = trim(preg_replace('/[^\p{L}\p{N}]+/u', '-', mb_strtolower($name, 'UTF-8')), '-');
        }
        if ($slug === '') {
            $slug = 'tag-' . substr(md5($name), 0, 8);
        }
        return $slug;
    }
}
