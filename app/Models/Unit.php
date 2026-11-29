<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Course;
use App\Models\Exercise;

class Unit extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'description',
        'folder_name',
        'show_in_list',
        'number',
        'icon',
        'parent_id' //foring key a unit para subtemas
    ];

    public function exercises(): HasMany
    {
        return $this->hasMany(Exercise::class);
    }
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class);
    }
    //Obtener el tema del que depedno si soy subtema
    public function parent():BelongsTo{
        return $this->belongsTo(Unit::class, 'parent_id');

    }
    //Obtener todos mis subtemas (si tengo)
    public function children():HasMany{
        return $this->hasMany(Unit::class, 'parent_id');
    }
}
