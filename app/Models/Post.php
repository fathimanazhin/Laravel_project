<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Post extends Model
{
    use HasFactory;

    // Allow mass assignment for these fields
    protected $fillable = ['user_id', 'title', 'content'];

    /**
     * Relationship: Post belongs to a user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}