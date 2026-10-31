<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['title', 'image_path', 'content'])]
class Article extends Model
{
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
}
