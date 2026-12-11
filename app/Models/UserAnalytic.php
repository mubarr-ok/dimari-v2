<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAnalytic extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'last_accessed_at', 'total_learning_time',
        'page_visits', 'last_module_id',
    ];

    protected $casts = [
        'last_accessed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
