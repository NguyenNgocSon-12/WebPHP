const MAX_QUANTITY = 10;

export function clampQuantity(quantity) {
    const parsedQuantity = Number.parseInt(quantity, 10);

    if (Number.isNaN(parsedQuantity)) {
        return 1;
    }

    return Math.min(MAX_QUANTITY, Math.max(1, parsedQuantity));
}

function cartItemKey(item) {
    return `${item.id}:${item.size ?? ''}:${item.color ?? ''}`;
}

export function upsertCartItem(items, incomingItem) {
    const nextItems = items.map((item) => ({ ...item }));
    const existingItem = nextItems.find((item) => cartItemKey(item) === cartItemKey(incomingItem));

    if (existingItem) {
        existingItem.quantity = clampQuantity(existingItem.quantity + incomingItem.quantity);

        return nextItems;
    }

    return [...nextItems, { ...incomingItem, quantity: clampQuantity(incomingItem.quantity) }];
}

export function calculateSubtotal(items) {
    return items.reduce((subtotal, item) => subtotal + Number(item.price) * clampQuantity(item.quantity), 0);
}

function normalizeSearchValue(value) {
    return String(value ?? '')
        .normalize('NFD')
        .replace(/\p{Diacritic}/gu, '')
        .replace(/đ/gi, 'd')
        .toLocaleLowerCase('vi')
        .trim();
}

export function filterProducts(products, filters) {
    const normalizedQuery = normalizeSearchValue(filters.query);
    const maxPrice = Number(filters.maxPrice ?? Number.POSITIVE_INFINITY);

    const filteredProducts = products.filter((product) => {
        const searchableText = normalizeSearchValue(`${product.name} ${product.category} ${product.brand}`);
        const matchesQuery = normalizedQuery === '' || searchableText.includes(normalizedQuery);
        const matchesCategory = filters.categories.length === 0 || filters.categories.includes(product.category);
        const matchesBrand = filters.brands.length === 0 || filters.brands.includes(product.brand);
        const matchesPrice = Number(product.price) <= maxPrice;

        return matchesQuery && matchesCategory && matchesBrand && matchesPrice;
    });

    return filteredProducts.toSorted((firstProduct, secondProduct) => {
        if (filters.sort === 'price-asc') {
            return firstProduct.price - secondProduct.price;
        }

        if (filters.sort === 'price-desc') {
            return secondProduct.price - firstProduct.price;
        }

        if (filters.sort === 'rating') {
            return secondProduct.rating - firstProduct.rating;
        }

        return 0;
    });
}

export function validateCheckout(values) {
    const errors = {};
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phoneDigits = String(values.phone ?? '').replace(/\D/g, '');

    if (!String(values.name ?? '').trim()) {
        errors.name = 'Vui lòng nhập họ và tên.';
    }

    if (!emailPattern.test(String(values.email ?? '').trim())) {
        errors.email = 'Email chưa đúng định dạng.';
    }

    if (!phoneDigits) {
        errors.phone = 'Vui lòng nhập số điện thoại.';
    } else if (phoneDigits.length < 9 || phoneDigits.length > 11) {
        errors.phone = 'Số điện thoại phải có từ 9 đến 11 chữ số.';
    }

    if (!String(values.address ?? '').trim()) {
        errors.address = 'Vui lòng nhập địa chỉ nhận hàng.';
    }

    return errors;
}

export function formatCurrency(value) {
    return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND',
        maximumFractionDigits: 0,
    }).format(value);
}
