<?php

namespace App\Services;

use App\Models\Category;
use App\Models\User;
use App\Services\CloudinaryService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\UploadedFile;
use InvalidArgumentException;

class CategoryService
{
    public function __construct(
        private CloudinaryService $cloudinaryService
    ) {}

    public function create(array $data, ?UploadedFile $imageFile = null): Category
    {
        // Kategori adının benzersiz olup olmadığını kontrol et
        $existingCategory = Category::where('name', $data['name'])->first();
        if ($existingCategory) {
            throw new InvalidArgumentException("Bu kategori adı zaten kullanılıyor: {$data['name']}");
        }

        // Kullanıcı kontrolü
        $createdBy = null;
        if (!empty($data['created_by_id'])) {
            $createdBy = User::find($data['created_by_id']);
            if (!$createdBy) {
                throw new ModelNotFoundException("Kullanıcı bulunamadı: {$data['created_by_id']}");
            }
        }

        // Resim yükleme
        $imageData = $data['image'] ?? null;
        if ($imageFile) {
            try {
                $uploadResult = $this->cloudinaryService->uploadCategoryImage($imageFile, $data['name']);
                $imageData = [
                    'public_id' => $uploadResult['public_id'],
                    'url' => $uploadResult['secure_url'],
                ];
            } catch (\Exception $error) {
                throw new InvalidArgumentException("Resim yükleme hatası: {$error->getMessage()}");
            }
        }

        return Category::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'image' => $imageData,
            'is_active' => $data['is_active'] ?? true,
            'order' => $data['order'] ?? 0,
            'created_by_id' => $createdBy?->id,
        ]);
    }

    public function findAll(?bool $isActive = null, ?int $limit = null): Collection
    {
        $query = Category::with(['createdBy', 'updatedBy'])
            ->withCount(['products' => function ($query) {
                $query->where('is_active', true);
            }])
            ->orderBy('order', 'asc')
            ->orderBy('name', 'asc');

        if ($isActive !== null) {
            $query->where('is_active', $isActive);
        }

        if ($limit) {
            $query->limit($limit);
        }

        return $query->get();
    }

    public function findAllWithFilters(array $filters)
    {
        $query = Category::with(['createdBy', 'updatedBy'])
            ->withCount(['products' => function ($query) {
                $query->where('is_active', true);
            }]);

        // Arama filtresi
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        // Aktiflik filtresi
        if (isset($filters['isActive'])) {
            $query->where('is_active', $filters['isActive']);
        }

        // Sıra filtresi
        if (isset($filters['minOrder'])) {
            $query->where('order', '>=', $filters['minOrder']);
        }

        if (isset($filters['maxOrder'])) {
            $query->where('order', '<=', $filters['maxOrder']);
        }

        // Ürün sayısı filtresi
        if (isset($filters['minProductCount'])) {
            $query->having('products_count', '>=', $filters['minProductCount']);
        }

        // Sıralama
        $validSortFields = ['name', 'order', 'created_at', 'updated_at'];
        $sortBy = in_array($filters['sortBy'] ?? '', $validSortFields) ? $filters['sortBy'] : 'order';
        $sortOrder = strtoupper($filters['sortOrder'] ?? '') === 'DESC' ? 'desc' : 'asc';

        $query->orderBy($sortBy, $sortOrder);

        // İkincil sıralama
        if ($sortBy !== 'name') {
            $query->orderBy('name', 'asc');
        }

        // Pagination
        return $query->paginate(10);
    }

    public function findOne(string $id): Category
    {
        $category = Category::with(['createdBy', 'updatedBy'])->find($id);

        if (!$category) {
            throw new ModelNotFoundException("Kategori bulunamadı: {$id}");
        }

        return $category;
    }

    public function findBySlug(string $slug): Category
    {
        $category = Category::with(['createdBy', 'updatedBy'])->where('slug', $slug)->first();

        if (!$category) {
            throw new ModelNotFoundException("Kategori bulunamadı: {$slug}");
        }

        return $category;
    }

    public function update(string $id, array $data, ?UploadedFile $imageFile = null): Category
    {
        $category = $this->findOne($id);

        // Kategori adı değiştiriliyorsa benzersizlik kontrolü
        if (!empty($data['name']) && $data['name'] !== $category->name) {
            $existingCategory = Category::where('name', $data['name'])->first();
            if ($existingCategory) {
                throw new InvalidArgumentException("Bu kategori adı zaten kullanılıyor: {$data['name']}");
            }
        }

        // Güncelleyen kullanıcı kontrolü
        $updatedBy = null;
        if (!empty($data['updated_by_id'])) {
            $updatedBy = User::find($data['updated_by_id']);
            if (!$updatedBy) {
                throw new ModelNotFoundException("Kullanıcı bulunamadı: {$data['updated_by_id']}");
            }
        }

        // Resim güncelleme
        $imageData = $data['image'] ?? $category->image;
        if ($imageFile) {
            try {
                // Önce yeni resmi yükle
                $uploadResult = $this->cloudinaryService->uploadCategoryImage(
                    $imageFile,
                    $data['name'] ?? $category->name
                );

                $newImageData = [
                    'public_id' => $uploadResult['public_id'],
                    'url' => $uploadResult['secure_url'],
                ];

                // Yeni resim başarıyla yüklendikten sonra eski resmi sil
                if ($category->image && isset($category->image['public_id'])) {
                    try {
                        $this->cloudinaryService->deleteFile($category->image['public_id']);
                    } catch (\Exception $deleteError) {
                        \Log::warning("Eski resim silme uyarısı: {$deleteError->getMessage()}");
                    }
                }

                $imageData = $newImageData;
            } catch (\Exception $error) {
                throw new InvalidArgumentException("Resim güncelleme hatası: {$error->getMessage()}");
            }
        }

        $category->update(array_filter([
            'name' => $data['name'] ?? $category->name,
            'description' => $data['description'] ?? $category->description,
            'image' => $imageData,
            'is_active' => $data['is_active'] ?? $category->is_active,
            'order' => $data['order'] ?? $category->order,
            'updated_by_id' => $updatedBy?->id,
        ], function ($value) {
            return $value !== null;
        }));

        return $category->fresh(['createdBy', 'updatedBy']);
    }

    public function remove(string $id): void
    {
        $category = $this->findOne($id);

        // Resim varsa Cloudinary'den sil
        if ($category->image && isset($category->image['public_id'])) {
            try {
                $this->cloudinaryService->deleteFile($category->image['public_id']);
            } catch (\Exception $error) {
                \Log::warning("Resim silme uyarısı: {$error->getMessage()}");
            }
        }

        $category->delete();
    }

    public function toggleActive(string $id): Category
    {
        $category = $this->findOne($id);
        $category->update(['is_active' => !$category->is_active]);

        return $category->fresh();
    }

    public function updateOrder(string $id, int $order): Category
    {
        $category = $this->findOne($id);
        $category->update(['order' => $order]);

        return $category->fresh();
    }

    public function getActiveCount(): int
    {
        return Category::where('is_active', true)->count();
    }

    public function searchCategories(string $searchTerm): Collection
    {
        return Category::where('name', 'ILIKE', "%{$searchTerm}%")
            ->orWhere('description', 'ILIKE', "%{$searchTerm}%")
            ->orderBy('name', 'asc')
            ->get();
    }
}