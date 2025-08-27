<?php

namespace App\Services;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;

class AddressService
{
    public function create(array $data): Address
    {
        $user = User::find($data['user_id']);
        if (!$user) {
            throw new ModelNotFoundException("Kullanıcı bulunamadı: {$data['user_id']}");
        }

        // Adres bilgilerinin doğruluğunu kontrol et
        if (empty($data['address']) || empty($data['city']) || empty($data['district'])) {
            throw new InvalidArgumentException('Adres, şehir ve ilçe bilgileri zorunludur');
        }

        // Eğer varsayılan adres olarak açıkça işaretlendiyse, diğer varsayılan adresleri güncelle
        if (array_key_exists('is_default', $data) && $this->boolTrue($data['is_default'])) {
            $this->resetDefaultAddresses($user->id);
        }

        return Address::create([
            'address_name' => $data['address_name'],
            'name' => $data['name'] ?? null,
            'lastname' => $data['lastname'] ?? null,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'],
            'district' => $data['district'],
            'city' => $data['city'],
            'postal_code' => $data['postal_code'] ?? null,
            'is_default' => $data['is_default'] ?? false,
            'user_id' => $user->id,
        ]);
    }

    public function findAll(): Collection
    {
        return Address::with('user')->get();
    }

    public function findOne(string $id): Address
    {
        $address = Address::with('user')->find($id);
        
        if (!$address) {
            throw new ModelNotFoundException("Adres bulunamadı: {$id}");
        }

        return $address;
    }

    public function findByUser(string $userId): Collection
    {
        $user = User::find($userId);
        if (!$user) {
            throw new ModelNotFoundException("Kullanıcı bulunamadı: {$userId}");
        }

        return Address::where('user_id', $userId)
            ->orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function update(string $id, array $data): Address
    {
        $address = $this->findOne($id);

        // Kullanıcı değiştirilmek isteniyorsa, yeni kullanıcıyı kontrol et
        if (!empty($data['user_id'])) {
            $user = User::find($data['user_id']);
            if (!$user) {
                throw new ModelNotFoundException("Kullanıcı bulunamadı: {$data['user_id']}");
            }
        }

        // Adres bilgilerinin doğruluğunu kontrol et
        if (isset($data['address']) && $data['address'] === '' ||
            isset($data['city']) && $data['city'] === '' ||
            isset($data['district']) && $data['district'] === '') {
            throw new InvalidArgumentException('Adres, şehir ve ilçe bilgileri boş olamaz');
        }

        // Eğer varsayılan adres olarak açıkça işaretlendiyse, diğer varsayılan adresleri güncelle
        if (array_key_exists('is_default', $data) && $this->boolTrue($data['is_default'])) {
            $this->resetDefaultAddresses($address->user_id);
        }

        $address->update(array_filter($data, function($value, $key) {
            // is_default null gelirse mevcut değeri koru, false/true gelirse güncelleme için iletilsin
            if ($key === 'is_default') {
                return $value === true || $value === false || $value === 1 || $value === 0 || $value === '1' || $value === '0';
            }
            return $value !== null;
        }, ARRAY_FILTER_USE_BOTH));

        return $address->fresh('user');
    }

    public function remove(string $id): void
    {
        $address = $this->findOne($id);
        $address->delete();
    }

    public function setDefaultAddress(string $userId, string $addressId): Address
    {
        $user = User::find($userId);
        if (!$user) {
            throw new ModelNotFoundException("Kullanıcı bulunamadı: {$userId}");
        }

        $address = Address::where('id', $addressId)
            ->where('user_id', $userId)
            ->first();

        if (!$address) {
            throw new ModelNotFoundException('Adres bulunamadı veya bu kullanıcıya ait değil');
        }

        // Diğer varsayılan adresleri sıfırla
        $this->resetDefaultAddresses($userId);

        // Bu adresi varsayılan olarak ayarla
        $address->update(['is_default' => true]);

        return $address->fresh();
    }

    private function resetDefaultAddresses(string $userId): void
    {
        Address::where('user_id', $userId)
            ->where('is_default', true)
            ->update(['is_default' => false]);
    }

    /**
     * Gelen değeri kesin boolean true olarak değerlendirir.
     */
    private function boolTrue(mixed $value): bool
    {
        if (is_bool($value)) return $value === true;
        if (is_int($value)) return $value === 1;
        if (is_string($value)) return in_array(strtolower($value), ['1', 'true', 'on', 'yes'], true);
        return false;
    }
}