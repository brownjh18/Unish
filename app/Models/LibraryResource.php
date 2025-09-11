<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class LibraryResource extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'title',
        'description',
        'type',
        'file_path',
        'url',
        'category',
        'uploaded_by',
        'borrowed_by',
        'borrowed_at',
        'due_date',
        'status',
    ];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
