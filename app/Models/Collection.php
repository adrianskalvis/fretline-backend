<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Collection extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'cover'];

    public function songs(): BelongsToMany
    {
        return $this->belongsToMany(Song::class)->withPivot('position')->orderByPivot('position');
    }
}
