<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['title', 'description', 'asigned_to', 'due_date', 'status'];

    public function employee() {
        return $this->belongsTo(Employee::class, 'asigned_to');
    }
}
