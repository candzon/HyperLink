<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Links extends Model
{

    protected $fillable = [
        'department_id',
        'name',
        'url',
        'created_by',
        'updated_by',
    ];

    public function department()
    {
        return $this->belongsTo(Departments::class, 'department_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function user_update()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

}
