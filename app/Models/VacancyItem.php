<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VacancyItem extends Model
{
    protected $guarded = ['id'];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }
}