<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Image;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    /** @use HasFactory<\Database\Factories\ArticleFactory> */
    use HasFactory;
   
    protected $fillable = [
        'name',
        'description',
        'price',
        'status',
        'user_id',
        

    ];
    /**
     * Get the attributes that should be cast.
     * 
     * @return array<string,string>
     */

    protected $casts=[
        'id' => "integer",
        'status' => 'boolean',
        

    ];
    
    public function images():MorphMany
    {
    return $this->morphMany(Image::class, 'imageable');
        
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }






}
