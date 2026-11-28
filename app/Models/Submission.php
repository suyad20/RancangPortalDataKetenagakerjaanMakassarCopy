<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Submission extends Model
{
    protected $guarded = ['id'];

    public function vacancies(): HasMany
    {
        return $this->hasMany(VacancyItem::class);
    }
}