<?php

namespace App\Models;

use App\Models\Concerns\HasCmsTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CmsFaq extends Model
{
    use HasCmsTranslations;

    protected $fillable = [
        'is_active',
        'show_on_home',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'show_on_home' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function translations(): HasMany
    {
        return $this->hasMany(CmsFaqTranslation::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeShownOnHome(Builder $query): Builder
    {
        return $query->where('show_on_home', true);
    }

    public function getQuestionAttribute(): ?string
    {
        return $this->translate()?->question;
    }

    public function getAnswerAttribute(): ?string
    {
        return $this->translate()?->answer;
    }
}
