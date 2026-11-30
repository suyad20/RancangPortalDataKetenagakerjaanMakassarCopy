<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Submission extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'bkk_partner' => 'boolean',
        'bkk_monitoring_checklist' => 'array',
    ];

    public function vacancies(): HasMany
    {
        return $this->hasMany(VacancyItem::class);
    }
}