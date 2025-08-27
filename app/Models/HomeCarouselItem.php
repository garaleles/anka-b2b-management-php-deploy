<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeCarouselItem extends Model
{
    use HasFactory, HasUuids;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'description',
        'image',
        'button_text',
        'button_url',
        'bg_color',
        'order',
        'is_active',
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = [
        'image_url',
        'image_public_id',
        'formatted_button_url',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'image' => 'json',
            'order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get active carousel items ordered by order field.
     */
    public static function getActiveItems()
    {
        return static::where('is_active', true)
                    ->orderBy('order')
                    ->get();
    }

    /**
     * Get image URL with fallback.
     */
    public function getImageUrlAttribute(): ?string
    {
        if ($this->image && isset($this->image['url'])) {
            return $this->image['url'];
        }
        return null;
    }

    /**
     * Get image public ID for Cloudinary.
     */
    public function getImagePublicIdAttribute(): ?string
    {
        if ($this->image && isset($this->image['public_id'])) {
            return $this->image['public_id'];
        }
        return null;
    }

    /**
     * Check if item has image.
     */
    public function hasImage(): bool
    {
        return !is_null($this->image_url);
    }

    /**
     * Check if item has button.
     */
    public function hasButton(): bool
    {
        return !empty($this->button_text) && !empty($this->button_url);
    }

    /**
     * Get formatted button URL (ensure it starts with http/https).
     */
    public function getFormattedButtonUrlAttribute(): ?string
    {
        if (empty($this->button_url)) {
            return null;
        }
        
        if (!preg_match('/^https?:\/\//', $this->button_url)) {
            return 'https://' . $this->button_url;
        }
        
        return $this->button_url;
    }

    /**
     * Get background color with fallback.
     */
    public function getBgColorAttribute($value): string
    {
        return $value ?: '#ffffff';
    }

    /**
     * Validate hex color format.
     */
    public function setBgColorAttribute($value): void
    {
        if ($value && !preg_match('/^#[0-9A-Fa-f]{6}$/', $value)) {
            $this->attributes['bg_color'] = '#ffffff';
        } else {
            $this->attributes['bg_color'] = $value;
        }
    }

    /**
     * Get CSS style for background color.
     */
    public function getBgStyleAttribute(): string
    {
        return 'background-color: ' . $this->bg_color;
    }

    /**
     * Check if background color is dark (for text color contrast).
     */
    public function isDarkBackground(): bool
    {
        $hex = str_replace('#', '', $this->bg_color);
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        
        // Calculate brightness using standard formula
        $brightness = (($r * 299) + ($g * 587) + ($b * 114)) / 1000;
        
        return $brightness < 128;
    }

    /**
     * Get text color based on background brightness.
     */
    public function getTextColorAttribute(): string
    {
        return $this->isDarkBackground() ? '#ffffff' : '#000000';
    }

    /**
     * Scope for active items.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for inactive items.
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * Scope for ordered items.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    /**
     * Scope for items with images.
     */
    public function scopeWithImages($query)
    {
        return $query->whereNotNull('image');
    }

    /**
     * Scope for items with buttons.
     */
    public function scopeWithButtons($query)
    {
        return $query->whereNotNull('button_text')
                    ->whereNotNull('button_url');
    }

    /**
     * Get next order number.
     */
    public static function getNextOrder(): int
    {
        return static::max('order') + 1;
    }

    /**
     * Reorder items.
     */
    public static function reorderItems(array $itemIds): void
    {
        foreach ($itemIds as $index => $itemId) {
            static::where('id', $itemId)->update(['order' => $index + 1]);
        }
    }

    /**
     * Get random background color if not set.
     */
    public static function getRandomBgColor(): string
    {
        $colors = [
            '#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4', '#FFEAA7',
            '#DDA0DD', '#98D8C8', '#F7DC6F', '#BB8FCE', '#85C1E9'
        ];
        
        return $colors[array_rand($colors)];
    }
}
