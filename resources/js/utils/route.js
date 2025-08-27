/**
 * Route helper function for Laravel routes in Vue.js
 * Usage: route('route.name', {param: value})
 */
export function route(name, params = {}) {
    // Route definitions
    const routes = {
        'admin.excel.product-template': '/admin/excel/product-template',
        'admin.excel.import-products': '/admin/excel/import-products',
        'admin.excel.price-template': '/admin/excel/price-template',
        'admin.excel.update-prices': '/admin/excel/update-prices',
        
        // Customer routes
        'siparislerim.pdf': '/siparislerim/{order}/pdf',
        'siparislerim.cancel': '/siparislerim/{order}/cancel',
        'siparislerim.reorder': '/siparislerim/{order}/reorder',
    };

    let url = routes[name];
    
    if (!url) {
        console.warn(`Route '${name}' not found`);
        return name;
    }

    // Replace parameters in the URL
    Object.keys(params).forEach(key => {
        url = url.replace(`{${key}}`, params[key]);
    });

    return url;
}
