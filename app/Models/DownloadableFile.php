<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class DownloadableFile extends Model
{
    use HasFactory, HasUuids;

    // Enum definitions for File Categories
    const CATEGORY_CATALOG = 'catalog';
    const CATEGORY_MANUAL = 'manual';
    const CATEGORY_PRICE_LIST = 'price_list';
    const CATEGORY_OTHER = 'other';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'description',
        'category',
        'file_path',
        'original_file_name',
        'file_type',
        'file_size',
        'download_count',
        'is_public',
        'show_in_header',
        'order',
        'uploaded_by_id',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'download_count' => 'integer',
            'is_public' => 'boolean',
            'show_in_header' => 'boolean',
            'order' => 'integer',
        ];
    }

    /**
     * Get the user who uploaded the file.
     */
    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by_id');
    }

    /**
     * Get all available file categories.
     */
    public static function getCategories(): array
    {
        return [
            self::CATEGORY_CATALOG => 'Katalog',
            self::CATEGORY_MANUAL => 'Kullanım Kılavuzu',
            self::CATEGORY_PRICE_LIST => 'Fiyat Listesi',
            self::CATEGORY_OTHER => 'Diğer',
        ];
    }

    /**
     * Get category label.
     */
    public function getCategoryLabel(): string
    {
        $categories = self::getCategories();
        return $categories[$this->category] ?? $this->category;
    }

    /**
     * Get file size in human readable format.
     */
    public function getFileSizeHumanAttribute(): string
    {
        $bytes = $this->file_size;
        
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    /**
     * Get file extension.
     */
    public function getFileExtensionAttribute(): string
    {
        return pathinfo($this->original_file_name, PATHINFO_EXTENSION);
    }

    /**
     * Get full file URL.
     */
    public function getFileUrlAttribute(): string
    {
        return Storage::url($this->file_path);
    }

    /**
     * Check if file exists on disk.
     */
    public function fileExists(): bool
    {
        return Storage::exists($this->file_path);
    }

    /**
     * Increment download count.
     */
    public function incrementDownloadCount(): void
    {
        $this->increment('download_count');
    }

    /**
     * Get file icon based on file type.
     */
    public function getFileIconAttribute(): string
    {
        $extension = strtolower($this->file_extension);
        
        $icons = [
            'pdf' => 'file-pdf',
            'doc' => 'file-word',
            'docx' => 'file-word',
            'xls' => 'file-excel',
            'xlsx' => 'file-excel',
            'ppt' => 'file-powerpoint',
            'pptx' => 'file-powerpoint',
            'zip' => 'file-archive',
            'rar' => 'file-archive',
            '7z' => 'file-archive',
            'jpg' => 'file-image',
            'jpeg' => 'file-image',
            'png' => 'file-image',
            'gif' => 'file-image',
            'txt' => 'file-text',
            'csv' => 'file-csv',
        ];
        
        return $icons[$extension] ?? 'file';
    }

    /**
     * Check if file is an image.
     */
    public function isImage(): bool
    {
        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
        return in_array(strtolower($this->file_extension), $imageExtensions);
    }

    /**
     * Check if file is a document.
     */
    public function isDocument(): bool
    {
        $documentExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt'];
        return in_array(strtolower($this->file_extension), $documentExtensions);
    }

    /**
     * Check if file is an archive.
     */
    public function isArchive(): bool
    {
        $archiveExtensions = ['zip', 'rar', '7z', 'tar', 'gz'];
        return in_array(strtolower($this->file_extension), $archiveExtensions);
    }

    /**
     * Delete file from storage.
     */
    public function deleteFile(): bool
    {
        if ($this->fileExists()) {
            return Storage::delete($this->file_path);
        }
        return true;
    }

    /**
     * Scope for public files.
     */
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    /**
     * Scope for private files.
     */
    public function scopePrivate($query)
    {
        return $query->where('is_public', false);
    }

    /**
     * Scope for header files.
     */
    public function scopeHeader($query)
    {
        return $query->where('show_in_header', true);
    }

    /**
     * Scope by category.
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope for catalogs.
     */
    public function scopeCatalogs($query)
    {
        return $query->where('category', self::CATEGORY_CATALOG);
    }

    /**
     * Scope for manuals.
     */
    public function scopeManuals($query)
    {
        return $query->where('category', self::CATEGORY_MANUAL);
    }

    /**
     * Scope for price lists.
     */
    public function scopePriceLists($query)
    {
        return $query->where('category', self::CATEGORY_PRICE_LIST);
    }

    /**
     * Scope for ordered files.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    /**
     * Scope for most downloaded files.
     */
    public function scopeMostDownloaded($query, $limit = 10)
    {
        return $query->orderBy('download_count', 'desc')->limit($limit);
    }

    /**
     * Scope for recent files.
     */
    public function scopeRecent($query, $limit = 10)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    /**
     * Boot method to handle file deletion.
     */
    protected static function boot()
    {
        parent::boot();
        
        static::deleting(function ($file) {
            $file->deleteFile();
        });
    }
}
