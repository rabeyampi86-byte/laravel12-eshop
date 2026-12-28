<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    // The fields a form may fill. user_id is set by the controller, not by the form.
    protected $fillable = ['title', 'description'];

    // The user who wrote the post
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
