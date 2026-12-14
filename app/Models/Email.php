<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Email extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_id',
        'certificate_id',
        'to_email',
        'cc_email',
        'to_name',
        'from_email',
        'from_name',
        'subject',
        'body',
        'folder',
        'label',
        'is_read',
        'is_starred',
        'attachments',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'is_starred' => 'boolean',
        'attachments' => 'array',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function certificate()
    {
        return $this->belongsTo(StandardCertificate::class);
    }

    // Scopes for folders
    public function scopeInbox($query)
    {
        return $query->where('folder', 'inbox');
    }

    public function scopeSent($query)
    {
        return $query->where('folder', 'sent');
    }

    public function scopeDraft($query)
    {
        return $query->where('folder', 'draft');
    }

    public function scopeSpam($query)
    {
        return $query->where('folder', 'spam');
    }

    public function scopeTrash($query)
    {
        return $query->where('folder', 'trash');
    }

    public function scopeStarred($query)
    {
        return $query->where('is_starred', true);
    }

    public function scopeByLabel($query, $label)
    {
        return $query->where('label', $label);
    }
}
