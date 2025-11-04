<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['user_id','title','slug','excerpt','content','status','published_at','seo'];

    protected $casts = [
        'seo' => 'array',
        'published_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });
    }

    public function user() { return $this->belongsTo(User::class); }

    public function categories() { return $this->belongsToMany(Category::class, 'post_category'); }

    public function tags() { return $this->belongsToMany(Tag::class, 'post_tag'); }

    public function scopePublished($q) {
        return $q->where('status', 'published');
    }
}
