<?php

namespace App\Services;

use App\Models\SubSubcategory;
use App\Models\Subcategory;
use App\Models\User;
use App\Services\CloudinaryService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\UploadedFile;
use InvalidArgumentException;

class SubSubcategoryService
{
    public function __construct(
        private CloudinaryService $cloudinaryService
    ) {}

    public function create(array $data, ?UploadedFile $imageFile = null): SubSubcategory
    {
        // Alt kategoriyi kontrol et
        $subcategory = Subcategory::where('id', $data['subcategory_id'])
            ->where('is_active', true)
            ->first();

        if (!$subcategory) {
            throw new ModelNotFoundException('Alt kategori bulunamadı');
        }

        // Aynı isimde alt-alt kategori var mı kontrol et
        $existingSubSubcategory = SubSubcategory::where('name', $data['name'])
            ->where('subcategory_id', $data['subcategory_id'])
            ->first();

        if ($existingSubSubcategory) {
            throw new InvalidArgumentException('Bu alt kategori altında aynı isimde alt-alt kategori zaten mevcut');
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

        return SubSubcategory::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'image' => $imageData,
            'is_active' => $data['is_active'] ?? true,
            'order' => $data['order'] ?? 0,
            'subcategory_id' => $data['subcategory_id'],
            'created_by_id' => $createdBy?->id,
        ]);
    }

    public function findAll(): Collection
    {
        return SubSubcategory::with(['subcategory', 'subcategory.category'])
            ->withCount(['products' => function ($query) {
                $query->where('is_active', true);
            }])
            ->orderBy('order', 'asc')
            ->orderBy('name', 'asc')
            ->get();
    }

    public function findAllWithFilters(array $filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = SubSubcategory::with(['subcategory', 'subcategory.category'])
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

        // Alt kategori filtresi
        if (!empty($filters['subcategory_id'])) {
            $query->where('subcategory_id', $filters['subcategory_id']);
        }

        // Ana kategori filtresi (subcategory üzerinden)
        if (!empty($filters['category_id'])) {
            $query->whereHas('subcategory', function ($q) use ($filters) {
                $q->where('category_id', $filters['category_id']);
            });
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

    public function findBySubcategory(string $subcategoryId): Collection
    {
        return SubSubcategory::where('subcategory_id', $subcategoryId)
            ->where('is_active', true)
            ->orderBy('order', 'asc')
            ->orderBy('name', 'asc')
            ->get();
    }

    public function findOne(string $id): SubSubcategory
    {
        $subSubcategory = SubSubcategory::with(['subcategory', 'subcategory.category'])->find($id);

        if (!$subSubcategory) {
            throw new ModelNotFoundException('Alt-alt kategori bulunamadı');
        }

        return $subSubcategory;
    }

    public function update(string $id, array $data): SubSubcategory
    {
        $subSubcategory = $this->findOne($id);

        // Eğer alt kategori değiştiriliyorsa kontrol et
        if (!empty($data['subcategory_id']) && $data['subcategory_id'] !== $subSubcategory->subcategory_id) {
            $subcategory = Subcategory::where('id', $data['subcategory_id'])
                ->where('is_active', true)
                ->first();

            if (!$subcategory) {
                throw new ModelNotFoundException('Alt kategori bulunamadı');
            }
        }

        // İsim değiştiriliyorsa aynı isimde başka alt-alt kategori var mı kontrol et
        if (!empty($data['name']) && $data['name'] !== $subSubcategory->name) {
            $existingSubSubcategory = SubSubcategory::where('name', $data['name'])
                ->where('subcategory_id', $data['subcategory_id'] ?? $subSubcategory->subcategory_id)
                ->where('id', '!=', $id)
                ->first();

            if ($existingSubSubcategory) {
                throw new InvalidArgumentException('Bu alt kategori altında aynı isimde alt-alt kategori zaten mevcut');
            }
        }

        $subSubcategory->update(array_filter($data, function ($value) {
            return $value !== null;
        }));

        return $subSubcategory->fresh(['subcategory', 'subcategory.category']);
    }

    public function remove(string $id): void
    {
        $subSubcategory = $this->findOne($id);
        $subSubcategory->delete();
    }

    public function toggleActive(string $id): SubSubcategory
    {
        $subSubcategory = $this->findOne($id);
        $subSubcategory->update(['is_active' => !$subSubcategory->is_active]);

        return $subSubcategory->fresh();
    }
}