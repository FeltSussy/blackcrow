<?php

namespace App\Services\Admin;

use App\Models\Article;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ArticleService
{
    public function store(array $data)
    {
        $images = $data['images'] ?? null;
        $coverIndex = $data['cover_index'] ?? null;
        $savedImageNames = [];
        $imagesInfo = [];

        try {
            if (!empty($images) && isset($coverIndex)) {
                $imagesInfo = $this->storeImages($images, $coverIndex, $savedImageNames);
            }

            DB::transaction(function () use ($data, $imagesInfo) {
                $article = Article::create([
                    'title' => $data['title'],
                    'content' => $data['content'],
                ]);

                foreach ($imagesInfo as $info) {
                    $article->images()->create([
                        "path" => $info['path'],
                        "cover" => $info['isCover'],
                    ]);
                }
            });

        } catch (\Throwable $e) {
            try {
                foreach ($savedImageNames as $imageName) {
                    if (Storage::disk('public')->exists("news/{$imageName}")) {
                        Storage::disk('public')->delete("news/{$imageName}");
                    }
                }
            } catch (\Throwable $cleanupException) {
                throw $cleanupException;
            }
        }
    }

    private function storeImages(array $images, int $coverIndex, array &$savedImageNames): array
    {
        $imagesInfo = [];

        foreach ($images as $index => $image) {
            $name = $image->hashName();
            $savedImages[] = $name;
            $path = $image->storeAs('news', $name, 'public');
            $isCover = $coverIndex === $index;
            if ($path === false) {
                throw new \Exception('Failed to save the image');
            }
            $imagesInfo[] = ['name' => $name, 'path' => $path, 'isCover' => $isCover];
        }

        return $imagesInfo;
    }
}
