<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public const COLORS = ['Gray', 'Red', 'Yellow', 'Green', 'Blue', 'Purple'];

    /** @use HasFactory<\Database\Factories\CategoriesFactory> */
    use HasFactory;

    protected $fillable = ['user_id', 'name', 'color'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function wishlists()
    {
        return $this->belongsToMany(Wishlist::class);
    }

    public function outgoings_recurring()
    {
        return $this->belongsToMany(OutgoingsRecurring::class, relatedPivotKey: 'outgoings_recurring_id');
    }

    public function outgoings()
    {
        return $this->belongsToMany(Outgoing::class);
    }

    public function css_classes() {

        switch($this->color) {
            case('Gray'):
                $badge_color = 'bg-gray-50 text-gray-600 ring-gray-500/10 dark:bg-slate-800 dark:text-slate-200';
                break;

            case('Red'):
                $badge_color = 'bg-red-50 text-red-700 ring-red-600/10 dark:bg-red-950 dark:text-red-200';
                break;

            case('Yellow'):
                $badge_color = 'bg-yellow-50 text-yellow-800 ring-yellow-600/20 dark:bg-yellow-950 dark:text-yellow-200';
                break;

            case('Green'):
                $badge_color = 'bg-green-50 text-green-700 ring-green-600/20 dark:bg-green-950 dark:text-green-200';
                break;

            case('Blue'):
                $badge_color = 'bg-blue-50 text-blue-700 ring-blue-700/10 dark:bg-blue-950 dark:text-blue-200';
                break;

            case('Purple'):
                $badge_color = 'bg-purple-50 text-purple-700 ring-purple-700/10 dark:bg-purple-950 dark:text-purple-200';
                break;
        }

        return $badge_color;

    }
}
