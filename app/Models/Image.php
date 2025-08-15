<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use App\Models\Article;
use Database\Factories\ImageFactory;

class Image extends Model
{
    /** @use HasFactory<\Database\Factories\ImageFactory> */
    use HasFactory;

    protected $fillable=[
        'url',
        'imageable_id',
        'imageable_type',
        'created_at',
        'updated_at',
    ];

    protected function casts():array
    {
        return[
            'id'=>'integer',
        ];
    }

      /**
     * Define the polymorphic relationship.
     * 
     * @return MorphTo 
     */
    
     public function imageable(): MorphTo
     {
        return $this->morphTo();
     }



}
