<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    //
    protected $fillable = [
        'title', 
        'content', 
        'image', 
        'user_id',
        'category_id',
        'categories',
    ];
     public $timestamps = true;
      public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
   
public function category()
{
    return $this->belongsTo(Category::class, 'category_id');
    return $this->belongsTo(Category::class)->withDefault([
        'name' => 'Uncategorized', ]);
}

}
