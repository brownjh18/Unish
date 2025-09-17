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
        'library_id',
        'tenant_id',
    ];

    protected $casts = [
        'borrowed_at' => 'datetime',
        'due_date' => 'datetime',
    ];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function borrower()
    {
        return $this->belongsTo(User::class, 'borrowed_by');
    }

    public function library()
    {
        return $this->belongsTo(Library::class);
    }
}
