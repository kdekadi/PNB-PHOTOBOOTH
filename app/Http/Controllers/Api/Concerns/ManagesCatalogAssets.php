<?php

namespace App\Http\Controllers\Api\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

trait ManagesCatalogAssets
{
    private function normalizeName(string $name): string
    {
        $collapsed = preg_replace('/\s+/u', ' ', trim($name));

        return $collapsed ?? trim($name);
    }

    private function isDuplicateName(string $table, string $pkColumn, string $name, ?int $ignoreId = null): bool
    {
        $lowerName = mb_strtolower($this->normalizeName($name), 'UTF-8');

        $query = DB::table($table)
            ->whereRaw('LOWER(name) = ?', [$lowerName]);

        if ($ignoreId !== null) {
            $query->where($pkColumn, '!=', $ignoreId);
        }

        return $query->exists();
    }

    private function filterCatalogRows($rows, Request $request)
    {
        $search = $request->filled('search')
            ? mb_strtolower((string) $request->input('search'), 'UTF-8')
            : null;
        $category = $request->filled('category')
            ? (string) $request->input('category')
            : null;

        if ($search === null && $category === null) {
            return $rows->values();
        }

        return $rows->filter(function ($item) use ($search, $category) {
            if ($search !== null) {
                $name = mb_strtolower((string) ($item->name ?? ''), 'UTF-8');
                if (! str_contains($name, $search)) {
                    return false;
                }
            }

            if ($category !== null && (string) ($item->id_categories ?? '') !== $category) {
                return false;
            }

            return true;
        })->values();
    }

    private function resolveImageUrl(?string $storagePath): ?string
    {
        if (! $storagePath) {
            return null;
        }

        if (preg_match('/^https?:\/\//i', $storagePath)) {
            return $storagePath;
        }

        $relative = $this->normalizePublicRelativePath($storagePath);

        return $relative !== '' ? url('storage/' . $relative) : null;
    }

    private function withImageUrl(?object $item): ?object
    {
        if (! $item) {
            return null;
        }

        $item->image_url = $this->resolveImageUrl($item->storage_path ?? null);

        return $item;
    }

    private function withImageUrlCollection($items)
    {
        return $items->map(fn ($item) => $this->withImageUrl($item));
    }

    private function normalizePublicRelativePath(?string $storagePath): string
    {
        if (! $storagePath) {
            return '';
        }

        return ltrim((string) preg_replace('/^\/?(storage\/)?/', '', $storagePath), '/');
    }

    private function deletePublicFileIfLocal(?string $storagePath): void
    {
        if (! $storagePath || preg_match('/^https?:\/\//i', $storagePath)) {
            return;
        }

        $relativePath = $this->normalizePublicRelativePath($storagePath);

        if ($relativePath !== '' && Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }
    }
}
