<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MediationCase extends Model
{
    public const CATEGORIES = ['Commercial Disputes', 'Employment Issues', 'Property Disputes', 'Family Matters', 'Contract Disputes', 'Intellectual Property', 'Consumer Disputes', 'Partnership Disputes'];

    public const STATUSES = ['pending', 'assigned', 'in_progress', 'completed', 'cancelled'];

    protected $fillable = ['title', 'description', 'category', 'urgency', 'preferred_date', 'scheduled_at', 'status', 'applicant_id', 'mediator_id'];

    protected function casts(): array
    {
        return ['preferred_date' => 'date', 'scheduled_at' => 'datetime'];
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'applicant_id');
    }

    public function mediator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mediator_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }
}
