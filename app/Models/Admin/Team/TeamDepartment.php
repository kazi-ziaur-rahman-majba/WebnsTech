<?php

namespace App\Models\Admin\Team;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamDepartment extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'subtitle',
        'slug',
        'sort_order',
        'status',
    ];

    public function members()
    {
        return $this->hasMany(TeamMember::class, 'department', 'name');
    }
}
