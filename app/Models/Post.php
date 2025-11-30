<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Post extends Model
{

    use HasFactory, SoftDeletes;

    

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'image',
        'title',
        'author',
        'tags',
        'content',
        'status',
        'publishing_date',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'publishing_date' => 'datetime',
    ];

    
    
        public function author()
        {
            return $this->belongsTo(Author::class);
        }
    
        public function category()
        {
            return $this->belongsTo(Category::class);
        }
    
        public function links()
        {
            return $this->hasMany(Link::class);
        }
        
    }




    