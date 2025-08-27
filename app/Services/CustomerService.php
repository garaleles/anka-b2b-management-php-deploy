<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use InvalidArgumentException;

class CustomerService
{
    private EmailService $emailService;

    public function __construct(EmailService $emailService)
    {
        $this->emailService = $emailService;
    }

    /**
     * Create a new customer
     */
    public function create(array $data): User
    {
        // Validate required fields
        if (empty($data['name']) || empty($data['lastname']) || empty($data['email']) || empty($data['password'])) {
            throw new InvalidArgumentException('Ad, soyad, e-posta ve şifre alanları zorunludur');
        }

        // Check if email already exists
        if (User::where('email', $data['email'])->exists()) {
            throw new InvalidArgumentException('Bu e-posta adresi zaten kullanımda');
        }

        // Store password for email before hashing
        $plainPassword = $data['password'];

        // Prepare customer data
        $customerData = [
            'companyname' => $data['companyname'] ?? null,
            'name' => $data['name'],
            'lastname' => $data['lastname'],
            'email' => $data['email'],
            'password' => $data['password'], // Will be hashed by model mutator
            'phone' => $data['phone'] ?? null,
            'taxoffice' => $data['taxoffice'] ?? null,
            'taxnumber' => $data['taxnumber'] ?? null,
            'type' => $data['type'] ?? User::TYPE_CORPORATE,
            'role' => User::ROLE_USER,
            'is_verified' => $data['is_verified'] ?? false,
            'verification_token' => Str::random(60),
        ];

        // Set verified_at if customer is verified
        if ($customerData['is_verified']) {
            $customerData['verified_at'] = now();
        }

        $customer = User::create($customerData);

        // Send welcome email with credentials
        try {
            $this->emailService->sendCustomerWelcomeEmail([
                'name' => $customer->name,
                'lastname' => $customer->lastname,
                'email' => $customer->email,
                'phone' => $customer->phone,
                'companyname' => $customer->companyname,
                'type' => $customer->type,
            ], $plainPassword);
            
            \Log::info('Welcome email sent to new customer', [
                'customer_id' => $customer->id,
                'email' => $customer->email
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to send welcome email to new customer', [
                'customer_id' => $customer->id,
                'email' => $customer->email,
                'error' => $e->getMessage()
            ]);
            // Don't throw exception, customer creation should continue
        }

        return $customer;
    }

    /**
     * Find all customers with filters and pagination
     */
    public function findAllWithFilters(array $filters = []): array
    {
        $query = User::where('role', User::ROLE_USER);

        // Apply filters
        if (!empty($filters['search'])) {
            $search = '%' . $filters['search'] . '%';
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', $search)
                  ->orWhere('lastname', 'like', $search)
                  ->orWhere('email', 'like', $search)
                  ->orWhere('companyname', 'like', $search)
                  ->orWhere('phone', 'like', $search);
            });
        }

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (isset($filters['status'])) {
            if ($filters['status'] === 'verified') {
                $query->where('is_verified', true);
            } elseif ($filters['status'] === 'unverified') {
                $query->where('is_verified', false);
            }
        }

        // Apply sorting
        $sortBy = $filters['sortBy'] ?? 'created_at';
        $sortOrder = $filters['sortOrder'] ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $page = (int) ($filters['page'] ?? 1);
        $limit = (int) ($filters['limit'] ?? 10);
        
        $total = $query->count();
        $customers = $query->skip(($page - 1) * $limit)
                          ->take($limit)
                          ->withCount(['orders', 'addresses'])
                          ->get();

        return [
            'data' => $customers,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'totalPages' => (int) ceil($total / $limit),
        ];
    }

    /**
     * Find a customer by ID
     */
    public function findOne(string $id): User
    {
        $customer = User::where('role', User::ROLE_USER)
                       ->where('id', $id)
                       ->withCount(['orders', 'addresses'])
                       ->with(['orders' => function ($query) {
                           $query->latest()->take(5);
                       }])
                       ->first();

        if (!$customer) {
            throw new ModelNotFoundException('Müşteri bulunamadı');
        }

        return $customer;
    }

    /**
     * Update a customer
     */
    public function update(string $id, array $data): User
    {
        $customer = $this->findOne($id);

        // Check email uniqueness if changed
        if (isset($data['email']) && $data['email'] !== $customer->email) {
            if (User::where('email', $data['email'])->where('id', '!=', $id)->exists()) {
                throw new InvalidArgumentException('Bu e-posta adresi zaten kullanımda');
            }
        }

        // Handle password update
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        // Handle verification status change
        if (isset($data['is_verified'])) {
            if ($data['is_verified'] && !$customer->is_verified) {
                $data['verified_at'] = now();
            } elseif (!$data['is_verified'] && $customer->is_verified) {
                $data['verified_at'] = null;
            }
        }

        $customer->update($data);

        return $customer->fresh();
    }

    /**
     * Delete a customer
     */
    public function delete(string $id): bool
    {
        $customer = $this->findOne($id);

        // Check if customer has orders
        if ($customer->orders()->count() > 0) {
            throw new InvalidArgumentException('Siparişi olan müşteri silinemez');
        }

        return $customer->delete();
    }

    /**
     * Toggle customer verified status
     */
    public function toggleVerified(string $id): User
    {
        $customer = $this->findOne($id);

        $newStatus = !$customer->is_verified;
        $customer->update([
            'is_verified' => $newStatus,
            'verified_at' => $newStatus ? now() : null,
        ]);

        return $customer->fresh();
    }

    /**
     * Send password reset email to customer
     */
    public function sendPasswordResetEmail(string $id): void
    {
        $customer = $this->findOne($id);

        // Generate password reset token
        $token = Str::random(60);
        $customer->update([
            'password_token' => $token,
            'password_token_expiration_date' => now()->addHours(24),
        ]);

        // Send email (this would typically use your email service)
        // For now, we'll just log it
        \Log::info('Password reset email would be sent', [
            'customer_id' => $customer->id,
            'email' => $customer->email,
            'token' => $token,
        ]);
    }

    /**
     * Get customer statistics
     */
    public function getStats(): array
    {
        $totalCustomers = User::where('role', User::ROLE_USER)->count();
        $verifiedCustomers = User::where('role', User::ROLE_USER)->where('is_verified', true)->count();
        $corporateCustomers = User::where('role', User::ROLE_USER)->where('type', User::TYPE_CORPORATE)->count();
        $individualCustomers = User::where('role', User::ROLE_USER)->where('type', User::TYPE_INDIVIDUAL)->count();
        
        // Recent customers (last 30 days)
        $recentCustomers = User::where('role', User::ROLE_USER)
                              ->where('created_at', '>=', now()->subDays(30))
                              ->count();

        return [
            'total' => $totalCustomers,
            'verified' => $verifiedCustomers,
            'unverified' => $totalCustomers - $verifiedCustomers,
            'corporate' => $corporateCustomers,
            'individual' => $individualCustomers,
            'recent' => $recentCustomers,
            'verification_rate' => $totalCustomers > 0 ? round(($verifiedCustomers / $totalCustomers) * 100, 1) : 0,
        ];
    }

    /**
     * Search customers by query
     */
    public function search(string $query, int $limit = 10): array
    {
        $customers = User::where('role', User::ROLE_USER)
                        ->where(function ($q) use ($query) {
                            $search = '%' . $query . '%';
                            $q->where('name', 'like', $search)
                              ->orWhere('lastname', 'like', $search)
                              ->orWhere('email', 'like', $search)
                              ->orWhere('companyname', 'like', $search);
                        })
                        ->limit($limit)
                        ->get(['id', 'name', 'lastname', 'email', 'companyname']);

        return $customers->toArray();
    }

    /**
     * Get customers for select options
     */
    public function getForSelect(): array
    {
        return User::where('role', User::ROLE_USER)
                  ->where('is_verified', true)
                  ->orderBy('name')
                  ->get(['id', 'name', 'lastname', 'email', 'companyname'])
                  ->map(function ($customer) {
                      return [
                          'id' => $customer->id,
                          'label' => $customer->companyname 
                              ? "{$customer->companyname} ({$customer->name} {$customer->lastname})"
                              : "{$customer->name} {$customer->lastname}",
                          'email' => $customer->email,
                      ];
                  })
                  ->toArray();
    }
}
