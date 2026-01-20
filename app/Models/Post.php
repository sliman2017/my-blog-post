<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'content',
        'priority',
        'author_id',
        'published_at',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function tags(){
        return $this->belongsToMany(Tag::class,
                                    'post_tag',
                                    'id_post',
                                    'id_tag');
    }

    public function favoriteBy(){
        return $this->belongsToMany(User::class, 'favorites')
            ->withTimestamps();
    }

}
