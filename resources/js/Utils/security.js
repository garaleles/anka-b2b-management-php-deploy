import { router } from '@inertiajs/vue3';

/**
 * Kullanıcının rolüne göre güvenli route yönlendirmesi yapar
 */
export const secureRedirect = (user, fallbackRoute = 'public.home') => {
    if (!user) {
        router.visit(route('login'));
        return;
    }

    if (user.role === 'admin' && user.is_verified) {
        router.visit(route('admin.dashboard'));
    } else if (user.role === 'user' && user.is_verified) {
        router.visit(route('customer.dashboard'));
    } else if (!user.is_verified) {
        router.visit(route('verification.notice'));
    } else {
        router.visit(route(fallbackRoute));
    }
};

/**
 * Kullanıcının admin yetkisi olup olmadığını kontrol eder
 */
export const canAccessAdmin = (user) => {
    return user && user.role === 'admin' && user.is_verified;
};

/**
 * Kullanıcının customer yetkisi olup olmadığını kontrol eder
 */
export const canAccessCustomer = (user) => {
    return user && user.role === 'user' && user.is_verified;
};

/**
 * Kullanıcının belirli bir rolü olup olmadığını kontrol eder
 */
export const hasRole = (user, role) => {
    return user && user.role === role;
};

/**
 * Kullanıcının doğrulanmış olup olmadığını kontrol eder
 */
export const isVerified = (user) => {
    return user && user.is_verified;
};

/**
 * Güvenlik duvarı - unauthorized erişimleri engeller
 */
export const securityGuard = (user, requiredRole, fallbackRoute = null) => {
    if (!user) {
        console.warn('Security Guard: Kullanıcı giriş yapmamış');
        router.visit(route('login'));
        return false;
    }

    if (!user.is_verified) {
        console.warn('Security Guard: Kullanıcı doğrulanmamış');
        router.visit(route('verification.notice'));
        return false;
    }

    if (requiredRole && user.role !== requiredRole) {
        console.warn(`Security Guard: Yetkisiz erişim! Gerekli rol: ${requiredRole}, Kullanıcı rolü: ${user.role}`);
        
        if (fallbackRoute) {
            router.visit(route(fallbackRoute));
        } else {
            secureRedirect(user);
        }
        return false;
    }

    return true;
};
