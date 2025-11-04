<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = ['menu_id','parent_id','title','url','page_id','sort_order','target'];

    public function menu() { return $this->belongsTo(Menu::class); }
    public function parent() { return $this->belongsTo(MenuItem::class, 'parent_id'); }
    public function children() { return $this->hasMany(MenuItem::class, 'parent_id'); }
    public function page() { return $this->belongsTo(Page::class); }

    public function getHrefAttribute()
    {
        if ($this->url) return $this->url;
        if ($this->page) return '/'.$this->page->slug;
        return '#';
    }
}
