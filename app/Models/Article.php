<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'image_path', 'content'])]
#[UseFactory(ArticleFactory::class)]
class Article extends Model
{
    use HasFactory;

    protected function excerpt(): Attribute
    {
        return Attribute::make(
            get: fn () => Str::limit(
                    value: $this->content,
                    limit: 100,
                    end: '...',
                    preserveWords: true
                )
        );
    }

    public function images(): HasMany
    {
        return $this->hasMany(ArticleImage::class);
    }
}
