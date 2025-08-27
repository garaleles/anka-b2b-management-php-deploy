<?php

namespace App\Services;

use App\Models\HomeCarouselItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class HomeContentService
{
    // Home Carousel Items
    public function createCarouselItem(array $data): HomeCarouselItem
    {
        return HomeCarouselItem::create($data);
    }

    public function findAllCarouselItems(array $filters = []): Collection
    {
        $query = HomeCarouselItem::query()
            ->orderBy('order', 'asc')
            ->orderBy('created_at', 'desc');

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('title', 'LIKE', '%' . $filters['search'] . '%')
                  ->orWhere('description', 'LIKE', '%' . $filters['search'] . '%');
            });
        }

        return $query->get();
    }

    public function findActiveCarouselItems(): Collection
    {
        return $this->findAllCarouselItems(['is_active' => true]);
    }

    public function findOneCarouselItem(string $id): HomeCarouselItem
    {
        $carouselItem = HomeCarouselItem::find($id);

        if (!$carouselItem) {
            throw new ModelNotFoundException('Carousel item bulunamadı');
        }

        return $carouselItem;
    }

    public function updateCarouselItem(string $id, array $data): HomeCarouselItem
    {
        $carouselItem = $this->findOneCarouselItem($id);
        $carouselItem->update($data);
        return $carouselItem->fresh();
    }

    public function removeCarouselItem(string $id): bool
    {
        $carouselItem = $this->findOneCarouselItem($id);
        return $carouselItem->delete();
    }

    public function toggleCarouselItemActive(string $id): HomeCarouselItem
    {
        $carouselItem = $this->findOneCarouselItem($id);
        $carouselItem->is_active = !$carouselItem->is_active;
        $carouselItem->save();
        return $carouselItem;
    }

    // Combined methods for public API
    public function getHomePageContent(): array
    {
        $boxItems = $this->findActiveBoxItems();
        $carouselItems = $this->findActiveCarouselItems();

        return [
            'box_items' => $boxItems,
            'carousel_items' => $carouselItems,
        ];
    }

    public function getHomeContentStats(): array
    {
        $totalCarouselItems = HomeCarouselItem::count();
        $activeCarouselItems = HomeCarouselItem::where('is_active', true)->count();

        return [
            'carousel_items' => [
                'total' => $totalCarouselItems,
                'active' => $activeCarouselItems,
            ],
        ];
    }
}
