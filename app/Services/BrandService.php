<?php

namespace App\Services;

use App\Models\Brand;
use App\Models\User;
use App\Services\CloudinaryService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\UploadedFile;
use InvalidArgumentException;
use Illuminate\Database\Eloquent\Builder;

class BrandService
{
    public function __construct(
        private CloudinaryService $cloudinaryService
    ) {}

    public function create(array $data, ?UploadedFile $logoFile = null): Brand
    {
        // Marka adının benzersiz olup olmadığını kontrol et
        $existingBrand = Brand::where('name', $data['name'])->first();
        if ($existingBrand) {
            throw new InvalidArgumentException("Bu marka adı zaten kullanılıyor: {$data['name']}");
        }

        // Kullanıcı kontrolü
        $createdBy = null;
        if (!empty($data['created_by_id'])) {
            $createdBy = User::find($data['created_by_id']);
            if (!$createdBy) {
                throw new ModelNotFoundException("Kullanıcı bulunamadı: {$data['created_by_id']}");
            }
        }

        // Logo yükleme
        $logoData = $data['logo'] ?? null;
        if ($logoFile) {
            try {
                $uploadResult = $this->cloudinaryService->uploadBrandLogo($logoFile, $data['name']);
                $logoData = [
                    'public_id' => $uploadResult['public_id'],
                    'url' => $uploadResult['secure_url'],
                ];
            } catch (\Exception $error) {
                throw new InvalidArgumentException("Logo yükleme hatası: {$error->getMessage()}");
            }
        }

        return Brand::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'logo' => $logoData,
            'website' => $data['website'] ?? null,
            'country' => $data['country'] ?? null,
            'is_active' => $data['is_active'] ?? true,
            'order' => $data['order'] ?? 0,
            'created_by_id' => $createdBy?->id,
        ]);
    }

    public function findAll(?bool $isActive = null, ?int $limit = null, ?string $sortBy = null): Collection
    {
        $query = Brand::with(['createdBy', 'updatedBy'])
            ->withCount(['products' => function ($query) {
                $query->where('is_active', true);
            }]);

        if ($isActive !== null) {
            $query->where('is_active', $isActive);
        }

        // Sıralama
        if ($sortBy === 'productCount') {
            $query->orderBy('products_count', 'desc');
        } else {
            $query->orderBy('order', 'asc')->orderBy('name', 'asc');
        }

        if ($limit) {
            $query->limit($limit);
        }

        return $query->get();
    }

    public function findAllWithFilters(array $filters): array
    {
        $page = $filters['page'] ?? 1;
        $limit = $filters['limit'] ?? 10;
        
        $query = Brand::with(['createdBy', 'updatedBy'])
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

        // Durum filtresi
        if (isset($filters['status']) && $filters['status'] !== '') {
            $query->where('is_active', (bool) $filters['status']);
        }

        // Ülke filtresi
        if (!empty($filters['country'])) {
            $query->where('country', 'LIKE', "%{$filters['country']}%");
        }

        // Website filtresi
        if (isset($filters['hasWebsite'])) {
            if ($filters['hasWebsite']) {
                $query->whereNotNull('website')->where('website', '!=', '');
            } else {
                $query->where(function ($q) {
                    $q->whereNull('website')->orWhere('website', '');
                });
            }
        }

        // Ürün sayısı filtresi
        if (isset($filters['minProductCount'])) {
            $query->having('products_count', '>=', $filters['minProductCount']);
        }

        // Sıralama
        $validSortFields = ['name', 'country', 'created_at', 'updated_at', 'order', 'is_active'];
        $sortBy = in_array($filters['sortBy'] ?? '', $validSortFields) ? $filters['sortBy'] : 'created_at';
        $sortOrder = strtolower($filters['sortOrder'] ?? '') === 'asc' ? 'asc' : 'desc';

        $query->orderBy($sortBy, $sortOrder);

        // İkincil sıralama
        if ($sortBy !== 'name') {
            $query->orderBy('name', 'asc');
        }

        // Pagination
        $paginator = $query->paginate($limit, ['*'], 'page', $page);

        return [
            'data' => $paginator->items(),
            'total' => $paginator->total(),
            'page' => $paginator->currentPage(),
            'limit' => $paginator->perPage(),
            'totalPages' => $paginator->lastPage(),
        ];
    }

    public function findOne(string $id): Brand
    {
        $brand = Brand::with(['createdBy', 'updatedBy'])->find($id);

        if (!$brand) {
            throw new ModelNotFoundException("Marka bulunamadı: {$id}");
        }

        return $brand;
    }

    public function findBySlug(string $slug): Brand
    {
        $brand = Brand::with(['createdBy', 'updatedBy'])->where('slug', $slug)->first();

        if (!$brand) {
            throw new ModelNotFoundException("Marka bulunamadı: {$slug}");
        }

        return $brand;
    }

    public function update(string $id, array $data, ?UploadedFile $logoFile = null): Brand
    {
        $brand = $this->findOne($id);

        // Marka adı değiştiriliyorsa benzersizlik kontrolü
        if (!empty($data['name']) && $data['name'] !== $brand->name) {
            $existingBrand = Brand::where('name', $data['name'])->first();
            if ($existingBrand) {
                throw new InvalidArgumentException("Bu marka adı zaten kullanılıyor: {$data['name']}");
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

        // Logo güncelleme
        $logoData = $data['logo'] ?? $brand->logo;
        if ($logoFile) {
            try {
                // Önce yeni logoyu yükle
                $uploadResult = $this->cloudinaryService->uploadBrandLogo(
                    $logoFile,
                    $data['name'] ?? $brand->name
                );

                $newLogoData = [
                    'public_id' => $uploadResult['public_id'],
                    'url' => $uploadResult['secure_url'],
                ];

                // Yeni logo başarıyla yüklendikten sonra eski logoyu sil
                if ($brand->logo && isset($brand->logo['public_id'])) {
                    try {
                        $this->cloudinaryService->deleteFile($brand->logo['public_id']);
                    } catch (\Exception $deleteError) {
                        // Eski logo silinmezse sadece uyarı ver, işlemi durdurma
                        \Log::warning("Eski logo silme uyarısı: {$deleteError->getMessage()}");
                    }
                }

                $logoData = $newLogoData;
            } catch (\Exception $error) {
                throw new InvalidArgumentException("Logo güncelleme hatası: {$error->getMessage()}");
            }
        }

        $brand->update(array_filter([
            'name' => $data['name'] ?? $brand->name,
            'description' => $data['description'] ?? $brand->description,
            'logo' => $logoData,
            'website' => $data['website'] ?? $brand->website,
            'country' => $data['country'] ?? $brand->country,
            'is_active' => $data['is_active'] ?? $brand->is_active,
            'order' => $data['order'] ?? $brand->order,
            'updated_by_id' => $updatedBy?->id,
        ], function ($value) {
            return $value !== null;
        }));

        return $brand->fresh(['createdBy', 'updatedBy']);
    }

    public function remove(string $id): void
    {
        $brand = $this->findOne($id);

        // Logo varsa Cloudinary'den sil
        if ($brand->logo && isset($brand->logo['public_id'])) {
            try {
                $this->cloudinaryService->deleteFile($brand->logo['public_id']);
            } catch (\Exception $error) {
                \Log::warning("Logo silme uyarısı: {$error->getMessage()}");
            }
        }

        $brand->delete();
    }

    public function toggleActive(string $id): Brand
    {
        $brand = $this->findOne($id);
        $brand->update(['is_active' => !$brand->is_active]);

        return $brand->fresh();
    }

    public function updateOrder(string $id, int $order): Brand
    {
        $brand = $this->findOne($id);
        $brand->update(['order' => $order]);

        return $brand->fresh();
    }

    public function getActiveCount(): int
    {
        return Brand::where('is_active', true)->count();
    }

    public function searchBrands(string $searchTerm): Collection
    {
        return Brand::where('name', 'ILIKE', "%{$searchTerm}%")
            ->orWhere('description', 'ILIKE', "%{$searchTerm}%")
            ->orWhere('country', 'ILIKE', "%{$searchTerm}%")
            ->orderBy('name', 'asc')
            ->get();
    }

    public function getBrandsByCountry(string $country): Collection
    {
        return Brand::where('country', $country)
            ->where('is_active', true)
            ->orderBy('order', 'asc')
            ->orderBy('name', 'asc')
            ->get();
    }
}