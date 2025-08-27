<?php

namespace App\Services;

use App\Models\Subcategory;
use App\Models\Category;
use App\Models\User;
use App\Services\CloudinaryService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\UploadedFile;
use InvalidArgumentException;

class SubcategoryService
{
    public function __construct(
        private CloudinaryService $cloudinaryService
    ) {}

    public function create(array $data, ?UploadedFile $imageFile = null): Subcategory
    {
        // Ana kategoriyi kontrol et
        $category = Category::where('id', $data['category_id'])
            ->where('is_active', true)
            ->first();

        if (!$category) {
            throw new ModelNotFoundException('Ana kategori bulunamadı');
        }

        // Aynı isimde alt kategori var mı kontrol et
        $existingSubcategory = Subcategory::where('name', $data['name'])
            ->where('category_id', $data['category_id'])
            ->first();

        if ($existingSubcategory) {
            throw new InvalidArgumentException('Bu ana kategori altında aynı isimde alt kategori zaten mevcut');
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

        return Subcategory::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'image' => $imageData,
            'is_active' => $data['is_active'] ?? true,
            'order' => $data['order'] ?? 0,
            'category_id' => $data['category_id'],
            'created_by_id' => $createdBy?->id,
        ]);
    }

    public function findAll(): Collection
    {
        return Subcategory::with(['category'])
            ->withCount(['products' => function ($query) {
                $query->where('is_active', true);
            }])
            ->orderBy('order', 'asc')
            ->orderBy('name', 'asc')
            ->get();
    }

    public function findAllWithFilters(array $filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = Subcategory::with(['category'])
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

        // Kategori filtresi
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        // Aktiflik filtresi
        if (isset($filters['isActive'])) {
            $query->where('is_active', $filters['isActive']);
        }

        // Sıralama
        $sortBy = $filters['sortBy'] ?? 'order';
        $sortOrder = $filters['sortOrder'] ?? 'asc';
        
        if ($sortBy === 'products_count') {
            $query->orderBy('products_count', $sortOrder);
        } else {
            $query->orderBy($sortBy, $sortOrder);
        }

        // İkincil sıralama
        if ($sortBy !== 'name') {
            $query->orderBy('name', 'asc');
        }

        return $query->paginate(15);
    }

    public function findByCategory(string $categoryId): Collection
    {
        return Subcategory::where('category_id', $categoryId)
            ->where('is_active', true)
            ->with('subSubcategories')
            ->orderBy('order', 'asc')
            ->orderBy('name', 'asc')
            ->get();
    }

    public function findOne(string $id): Subcategory
    {
        $subcategory = Subcategory::with(['category', 'subSubcategories'])->find($id);

        if (!$subcategory) {
            throw new ModelNotFoundException('Alt kategori bulunamadı');
        }

        return $subcategory;
    }

    public function update(string $id, array $data): Subcategory
    {
        $subcategory = $this->findOne($id);

        // Eğer kategori değiştiriliyorsa kontrol et
        if (!empty($data['category_id']) && $data['category_id'] !== $subcategory->category_id) {
            $category = Category::where('id', $data['category_id'])
                ->where('is_active', true)
                ->first();

            if (!$category) {
                throw new ModelNotFoundException('Ana kategori bulunamadı');
            }
        }

        // İsim değiştiriliyorsa aynı isimde başka alt kategori var mı kontrol et
        if (!empty($data['name']) && $data['name'] !== $subcategory->name) {
            $existingSubcategory = Subcategory::where('name', $data['name'])
                ->where('category_id', $data['category_id'] ?? $subcategory->category_id)
                ->where('id', '!=', $id)
                ->first();

            if ($existingSubcategory) {
                throw new InvalidArgumentException('Bu ana kategori altında aynı isimde alt kategori zaten mevcut');
            }
        }

        $subcategory->update(array_filter($data, function ($value) {
            return $value !== null;
        }));

        return $subcategory->fresh(['category', 'subSubcategories']);
    }

    public function remove(string $id): void
    {
        $subcategory = $this->findOne($id);
        $subcategory->delete();
    }

    public function toggleActive(string $id): Subcategory
    {
        $subcategory = $this->findOne($id);
        $subcategory->update(['is_active' => !$subcategory->is_active]);

        return $subcategory->fresh();
    }
}