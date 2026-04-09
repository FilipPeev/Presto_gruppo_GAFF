<?php

namespace App\Models;

use App\Models\User;
use Laravel\Scout\Searchable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    use Searchable;

    protected $fillable = ['title', 'description', 'price','user_id', 'category_id', 'is_accepted', 'revisioned_by'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function setAccepted($value)
    {
        $this->is_accepted =$value;
        $this->revisioned_by = Auth::user()->id;
        $this->save();
        return true;
    }

    public static function ToBeRevisionedCount()
    {
        return Item::where('is_accepted',null)->count();
    }

    public function toSearchableArray()
    {
       return [
           'id' => $this->id,
           'title' => $this->title,
           'description' => $this->description,
           'category' => $this->category

       ];
    }

    public function images() : HasMany
    {
        return $this->hasMany(Image::class);
    }
}
