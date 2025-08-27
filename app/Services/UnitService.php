<?php

namespace App\Services;

use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use InvalidArgumentException;
use Illuminate\Database\Eloquent\Builder;

class UnitService
{
    /**
     * Create a new unit.
     */
    public function create(array $data): Unit
    {
        // Clean and validate data
        $data = $this->cleanUnitData($data);
        
        // Check if unit with same name or abbreviation exists
        $existingUnit = Unit::where('name', $data['name'])
            ->orWhere('abbreviation', $data['abbreviation'])
            ->first();

        if ($existingUnit) {
            throw new InvalidArgumentException('Bu isimde veya kısaltmada bir birim zaten mevcut');
        }

        // Validate base unit if provided
        if (!empty($data['base_unit_id'])) {
            $baseUnit = Unit::find($data['base_unit_id']);
            if (!$baseUnit) {
                throw new ModelNotFoundException('Temel birim bulunamadı');
            }
        }

        // Validate created by user if provided
        if (!empty($data['created_by_id'])) {
            $createdBy = User::find($data['created_by_id']);
            if (!$createdBy) {
                throw new ModelNotFoundException("Kullanıcı bulunamadı: {$data['created_by_id']}");
            }
        }

        return Unit::create($data);
    }

    /**
     * Get paginated units with filtering and sorting.
     */
    public function findAll(array $options = []): array
    {
        $search = $options['search'] ?? null;
        $status = $options['status'] ?? null;
        $page = $options['page'] ?? 1;
        $limit = $options['limit'] ?? 10;
        $sortBy = $options['sortBy'] ?? 'created_at';
        $sortOrder = $options['sortOrder'] ?? 'desc';

        $query = Unit::with(['baseUnit', 'createdBy', 'updatedBy']);

        // Apply search filter
        if ($search) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('abbreviation', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        // Apply status filter
        if ($status !== null && $status !== '') {
            $query->where('is_active', (bool) $status);
        }

        // Apply sorting
        $query->orderBy($sortBy, $sortOrder);

        // Get paginated results
        $paginator = $query->paginate($limit, ['*'], 'page', $page);

        return [
            'data' => $paginator->items(),
            'total' => $paginator->total(),
            'page' => $paginator->currentPage(),
            'limit' => $paginator->perPage(),
            'totalPages' => $paginator->lastPage(),
        ];
    }

    /**
     * Find unit by ID.
     */
    public function findOne(string $id): Unit
    {
        $unit = Unit::with(['baseUnit', 'derivedUnits', 'createdBy', 'updatedBy'])
            ->find($id);

        if (!$unit) {
            throw new ModelNotFoundException('Birim bulunamadı');
        }

        return $unit;
    }

    /**
     * Find unit by slug.
     */
    public function findBySlug(string $slug): Unit
    {
        $unit = Unit::with(['baseUnit', 'derivedUnits', 'createdBy', 'updatedBy'])
            ->where('slug', $slug)
            ->first();

        if (!$unit) {
            throw new ModelNotFoundException('Birim bulunamadı');
        }

        return $unit;
    }

    /**
     * Update unit.
     */
    public function update(string $id, array $data): Unit
    {
        // Clean and validate data
        $data = $this->cleanUnitData($data);
        
        $unit = Unit::find($id);

        if (!$unit) {
            throw new ModelNotFoundException('Birim bulunamadı');
        }

        // Check name uniqueness if name is being updated
        if (!empty($data['name']) && $data['name'] !== $unit->name) {
            $existing = Unit::where('name', $data['name'])
                ->where('id', '!=', $id)
                ->first();
            if ($existing) {
                throw new InvalidArgumentException('Bu isimde bir birim zaten mevcut');
            }
        }

        // Check abbreviation uniqueness if abbreviation is being updated
        if (!empty($data['abbreviation']) && $data['abbreviation'] !== $unit->abbreviation) {
            $existing = Unit::where('abbreviation', $data['abbreviation'])
                ->where('id', '!=', $id)
                ->first();
            if ($existing) {
                throw new InvalidArgumentException('Bu kısaltmada bir birim zaten mevcut');
            }
        }

        // Validate base unit if provided
        if (!empty($data['base_unit_id'])) {
            if ($data['base_unit_id'] === $id) {
                throw new InvalidArgumentException('Bir birim kendisine temel birim olamaz');
            }
            
            $baseUnit = Unit::find($data['base_unit_id']);
            if (!$baseUnit) {
                throw new ModelNotFoundException('Temel birim bulunamadı');
            }
        }

        // Validate updated by user if provided
        if (!empty($data['updated_by_id'])) {
            $updatedBy = User::find($data['updated_by_id']);
            if (!$updatedBy) {
                throw new ModelNotFoundException("Kullanıcı bulunamadı: {$data['updated_by_id']}");
            }
        }

        // Remove created_by_id from update data to preserve it
        unset($data['created_by_id']);
        
        $unit->update($data);
        return $unit->fresh(['baseUnit', 'derivedUnits', 'createdBy', 'updatedBy']);
    }

    /**
     * Delete unit.
     */
    public function remove(string $id): void
    {
        $unit = Unit::with('derivedUnits')->find($id);

        if (!$unit) {
            throw new ModelNotFoundException('Birim bulunamadı');
        }

        // Check if unit has derived units
        if ($unit->derivedUnits && $unit->derivedUnits->count() > 0) {
            throw new InvalidArgumentException(
                'Bu birim başka birimler tarafından temel birim olarak kullanıldığı için silinemez.'
            );
        }

        $unit->delete();
    }

    /**
     * Get all active units.
     */
    public function getActiveUnits(): Collection
    {
        return Unit::active()->ordered()->get();
    }

    /**
     * Get base units only.
     */
    public function getBaseUnits(): Collection
    {
        return Unit::baseUnits()->active()->ordered()->get();
    }

    /**
     * Get units by type.
     */
    public function getUnitsByType(string $type): Collection
    {
        return Unit::byType($type)->active()->ordered()->get();
    }

    /**
     * Search units.
     */
    public function search(string $query, int $limit = 10): Collection
    {
        return Unit::where('name', 'LIKE', "%{$query}%")
            ->orWhere('abbreviation', 'LIKE', "%{$query}%")
            ->active()
            ->ordered()
            ->limit($limit)
            ->get();
    }

    /**
     * Get unit count.
     */
    public function getActiveCount(): int
    {
        return Unit::active()->count();
    }

    /**
     * Clean and validate unit data.
     */
    private function cleanUnitData(array $data): array
    {
        return [
            'name' => trim($data['name'] ?? ''),
            'abbreviation' => trim($data['abbreviation'] ?? ''),
            'description' => !empty($data['description']) ? trim($data['description']) : null,
            'type' => $data['type'] ?? 'adet',
            'base_unit_id' => !empty($data['base_unit_id']) ? $data['base_unit_id'] : null,
            'conversion_factor' => isset($data['conversion_factor']) ? (float) $data['conversion_factor'] : 1.0,
            'is_active' => isset($data['is_active']) ? (bool) $data['is_active'] : true,
            'order' => isset($data['order']) ? (int) $data['order'] : 0,
            'icon' => !empty($data['icon']) ? trim($data['icon']) : 'box',
            'created_by_id' => $data['created_by_id'] ?? null,
            'updated_by_id' => $data['updated_by_id'] ?? null,
        ];
    }
}
