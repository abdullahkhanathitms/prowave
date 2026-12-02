<?php

namespace App\Models;

use Database\Factories\ProjectCategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectCategory extends Model
{
    /** @use HasFactory<ProjectCategoryFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'sort_order',
    ];

    /**
     * @return HasMany<PortfolioProject, $this>
     */
    public function projects(): HasMany
    {
        return $this->hasMany(PortfolioProject::class, 'category_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
