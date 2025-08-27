<?php

namespace App\Services;

use App\Models\DownloadableFile;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Illuminate\Database\Eloquent\Builder;

class DownloadableFileService
{
    /**
     * Create a new downloadable file.
     */
    public function create(array $data, ?string $uploadedById = null): DownloadableFile
    {
        // Validate file path exists
        if (!empty($data['file_path']) && !Storage::exists($data['file_path'])) {
            throw new InvalidArgumentException('Belirtilen dosya yolu bulunamadı');
        }

        // Validate uploaded by user if provided
        if ($uploadedById) {
            $uploadedBy = User::find($uploadedById);
            if (!$uploadedBy) {
                throw new ModelNotFoundException("Kullanıcı bulunamadı: {$uploadedById}");
            }
            $data['uploaded_by_id'] = $uploadedById;
        }

        return DownloadableFile::create($data);
    }

    /**
     * Upload and create a new downloadable file.
     */
    public function uploadFile(UploadedFile $file, array $data, ?string $uploadedById = null): DownloadableFile
    {
        // Store the file
        $filePath = $file->store('downloadable-files', 'public');

        // Prepare file data
        $fileData = array_merge($data, [
            'file_path' => $filePath,
            'original_file_name' => $file->getClientOriginalName(),
            'file_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);

        return $this->create($fileData, $uploadedById);
    }

    /**
     * Get all downloadable files with filtering.
     */
    public function findAll(array $options = []): Collection
    {
        $query = DownloadableFile::with(['uploadedBy'])
            ->orderBy('order', 'asc')
            ->orderBy('created_at', 'desc');

        // Apply filters
        if (!empty($options['category'])) {
            $query->byCategory($options['category']);
        }

        if (isset($options['is_public'])) {
            if ($options['is_public']) {
                $query->public();
            } else {
                $query->private();
            }
        }

        if (isset($options['show_in_header'])) {
            if ($options['show_in_header']) {
                $query->header();
            } else {
                $query->where('show_in_header', false);
            }
        }

        if (!empty($options['search'])) {
            $search = $options['search'];
            $query->where(function (Builder $q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhere('original_file_name', 'LIKE', "%{$search}%");
            });
        }

        return $query->get();
    }

    /**
     * Get public files only.
     */
    public function findPublic(array $options = []): Collection
    {
        return $this->findAll(array_merge($options, ['is_public' => true]));
    }

    /**
     * Get header files.
     */
    public function findHeaderFiles(): Collection
    {
        return $this->findAll(['is_public' => true, 'show_in_header' => true]);
    }

    /**
     * Get files by category.
     */
    public function findByCategory(string $category): Collection
    {
        return $this->findAll(['category' => $category, 'is_public' => true]);
    }

    /**
     * Find file by ID.
     */
    public function findOne(string $id): DownloadableFile
    {
        $file = DownloadableFile::with(['uploadedBy'])->find($id);

        if (!$file) {
            throw new ModelNotFoundException('Dosya bulunamadı');
        }

        return $file;
    }

    /**
     * Update downloadable file.
     */
    public function update(string $id, array $data): DownloadableFile
    {
        $file = $this->findOne($id);

        // Validate file path if being updated
        if (!empty($data['file_path']) && $data['file_path'] !== $file->file_path) {
            if (!Storage::exists($data['file_path'])) {
                throw new InvalidArgumentException('Belirtilen dosya yolu bulunamadı');
            }
        }

        $file->update($data);
        return $file->fresh(['uploadedBy']);
    }

    /**
     * Delete downloadable file.
     */
    public function remove(string $id): void
    {
        $file = $this->findOne($id);
        
        // Delete physical file (handled by model boot method)
        $file->delete();
    }

    /**
     * Increment download count.
     */
    public function incrementDownloadCount(string $id): DownloadableFile
    {
        $file = $this->findOne($id);
        $file->incrementDownloadCount();
        return $file->fresh(['uploadedBy']);
    }

    /**
     * Toggle public status.
     */
    public function togglePublic(string $id): DownloadableFile
    {
        $file = $this->findOne($id);
        $file->update(['is_public' => !$file->is_public]);
        return $file->fresh(['uploadedBy']);
    }

    /**
     * Toggle show in header status.
     */
    public function toggleShowInHeader(string $id): DownloadableFile
    {
        $file = $this->findOne($id);
        $file->update(['show_in_header' => !$file->show_in_header]);
        return $file->fresh(['uploadedBy']);
    }

    /**
     * Get file statistics.
     */
    public function getFileStats(): array
    {
        $totalFiles = DownloadableFile::count();
        $publicFiles = DownloadableFile::public()->count();
        $headerFiles = DownloadableFile::header()->count();
        
        $categoryStats = DownloadableFile::selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->category => $item->count];
            })
            ->toArray();

        $totalDownloads = DownloadableFile::sum('download_count');

        return [
            'total_files' => $totalFiles,
            'public_files' => $publicFiles,
            'header_files' => $headerFiles,
            'category_stats' => $categoryStats,
            'total_downloads' => $totalDownloads,
        ];
    }

    /**
     * Get most downloaded files.
     */
    public function getMostDownloaded(int $limit = 10): Collection
    {
        return DownloadableFile::public()
            ->mostDownloaded($limit)
            ->get();
    }

    /**
     * Get recent files.
     */
    public function getRecentFiles(int $limit = 10): Collection
    {
        return DownloadableFile::public()
            ->recent($limit)
            ->get();
    }

    /**
     * Search files.
     */
    public function search(string $query, int $limit = 10): Collection
    {
        return DownloadableFile::public()
            ->where(function (Builder $q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%")
                  ->orWhere('original_file_name', 'LIKE', "%{$query}%");
            })
            ->ordered()
            ->limit($limit)
            ->get();
    }

    /**
     * Get files by type.
     */
    public function getFilesByType(string $type): Collection
    {
        return DownloadableFile::public()
            ->where('file_type', 'LIKE', "%{$type}%")
            ->ordered()
            ->get();
    }

    /**
     * Get file categories with counts.
     */
    public function getCategoriesWithCounts(): array
    {
        $categories = DownloadableFile::getCategories();
        $counts = DownloadableFile::public()
            ->selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->pluck('count', 'category')
            ->toArray();

        return collect($categories)->map(function ($label, $key) use ($counts) {
            return [
                'key' => $key,
                'label' => $label,
                'count' => $counts[$key] ?? 0,
            ];
        })->values()->toArray();
    }
}
