<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PostStat extends Model
{
    use HasFactory;

    protected $table = 'post_stats';
    protected $fillable = ['post_id', 'likes', 'views', 'updated_at'];
    public $timestamps = false;

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
