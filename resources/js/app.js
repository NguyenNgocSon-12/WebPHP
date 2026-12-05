import Alpine from 'alpinejs';
import {
    ArrowDown,
    ArrowRight,
    ArrowUpRight,
    Bell,
    Boxes,
    CalendarDays,
    Check,
    ChevronDown,
    ChevronRight,
    CircleCheck,
    CircleUserRound,
    ClipboardList,
    Clock3,
    CreditCard,
    DollarSign,
    Eye,
    EyeOff,
    Heart,
    LayoutDashboard,
    LogOut,
    Mail,
    MapPin,
    Menu,
    Minus,
    MoreHorizontal,
    Package,
    PackageOpen,
    Palette,
    Pencil,
    Phone,
    Plus,
    RotateCcw,
    Search,
    SearchX,
    Shapes,
    ShieldCheck,
    ShoppingBag,
    ShoppingCart,
    SlidersHorizontal,
    Star,
    Tags,
    Trash2,
    TrendingDown,
    TrendingUp,
    Truck,
    User,
    Users,
    X,
    createIcons,
} from 'lucide';
import {
    calculateSubtotal,
    clampQuantity,
    filterProducts,
    formatCurrency,
    upsertCartItem,
    validateCheckout,
} from './store';

const iconSet = {
    ArrowDown,
    ArrowRight,
    ArrowUpRight,
    Bell,
    Boxes,
    CalendarDays,
    Check,
    ChevronDown,
    ChevronRight,
    CircleCheck,
    CircleUserRound,
    ClipboardList,
    Clock3,
    CreditCard,
    DollarSign,
    Eye,
    EyeOff,
    Heart,
    LayoutDashboard,
    LogOut,
    Mail,
    MapPin,
    Menu,
    Minus,
    MoreHorizontal,
    Package,
    PackageOpen,
    Palette,
    Pencil,
    Phone,
    Plus,
    RotateCcw,
    Search,
    SearchX,
    Shapes,
    ShieldCheck,
    ShoppingBag,
    ShoppingCart,
    SlidersHorizontal,
    Star,
    Tags,
    Trash2,
    TrendingDown,
    TrendingUp,
    Truck,
    User,
    Users,
    X,
};

function refreshIcons() {
    createIcons({
        icons: iconSet,
        attrs: {
            'aria-hidden': 'true',
            'stroke-width': 1.8,
        },
        inTemplates: true,
    });
}

Alpine.store('toast', {
    visible: false,
    message: '',
    timeout: null,
    show(message) {
        this.message = message;
        this.visible = true;
        window.clearTimeout(this.timeout);
        this.timeout = window.setTimeout(() => {
            this.visible = false;
        }, 3200);
    },
});

Alpine.store('cart', {
    items: [],
    init() {
        try {
            this.items = JSON.parse(window.localStorage.getItem('move-plus-cart') ?? '[]');
        } catch {
            this.items = [];
        }
    },
    get count() {
        return this.items.reduce((count, item) => count + item.quantity, 0);
    },
    get subtotal() {
        return calculateSubtotal(this.items);
    },
    add(item) {
        this.items = upsertCartItem(this.items, item);
        this.persist();
        Alpine.store('toast').show(`${item.name} đã được thêm vào giỏ.`);
    },
    updateQuantity(index, quantity) {
        this.items[index].quantity = clampQuantity(quantity);
        this.persist();
    },
    remove(index) {
        const [removedItem] = this.items.splice(index, 1);
        this.items = [...this.items];
        this.persist();

        if (removedItem) {
            Alpine.store('toast').show(`${removedItem.name} đã được xóa khỏi giỏ.`);
        }
    },
    clear() {
        this.items = [];
        this.persist();
    },
    persist() {
        window.localStorage.setItem('move-plus-cart', JSON.stringify(this.items));
    },
    money(value) {
        return formatCurrency(value);
    },
});

Alpine.data('catalog', (products, initialQuery = '') => ({
    products,
    query: initialQuery,
    categories: [],
    brands: [],
    maxPrice: 5000000,
    sort: 'featured',
    filtersOpen: false,
    get filteredProducts() {
        return filterProducts(this.products, this);
    },
    toggle(collectionName, value) {
        this[collectionName] = this[collectionName].includes(value)
            ? this[collectionName].filter((item) => item !== value)
            : [...this[collectionName], value];
    },
    reset() {
        this.query = '';
        this.categories = [];
        this.brands = [];
        this.maxPrice = 5000000;
        this.sort = 'featured';
    },
    money(value) {
        return formatCurrency(value);
    },
}));

Alpine.data('variantPicker', (variants, colors, initialVariantId = null, initialQuantity = 1) => {
    const initialVariant = variants.find((variant) => variant.id === Number(initialVariantId) && variant.stock > 0)
        ?? variants.find((variant) => variant.stock > 0)
        ?? variants[0]
        ?? null;

    return {
        variants,
        colors,
        selectedColor: initialVariant?.color ?? '',
        selectedSize: initialVariant?.size ?? '',
        selectedVariantId: initialVariant?.id ?? '',
        quantity: clampQuantity(initialQuantity),
        get selectedVariant() {
            return this.variants.find((variant) => variant.id === Number(this.selectedVariantId)) ?? null;
        },
        get availableSizes() {
            return [...new Set(
                this.variants
                    .filter((variant) => variant.color === this.selectedColor)
                    .map((variant) => variant.size),
            )];
        },
        colorStock(color) {
            return this.variants
                .filter((variant) => variant.color === color)
                .reduce((stock, variant) => stock + variant.stock, 0);
        },
        isSizeAvailable(size) {
            return this.variants.some((variant) => (
                variant.color === this.selectedColor
                && variant.size === size
                && variant.stock > 0
            ));
        },
        selectColor(color) {
            const matchingVariants = this.variants.filter((variant) => variant.color === color);
            const nextVariant = matchingVariants.find((variant) => variant.size === this.selectedSize && variant.stock > 0)
                ?? matchingVariants.find((variant) => variant.stock > 0)
                ?? matchingVariants[0];

            this.selectedColor = color;
            this.selectVariant(nextVariant);
        },
        selectSize(size) {
            const variant = this.variants.find((item) => (
                item.color === this.selectedColor
                && item.size === size
                && item.stock > 0
            ));

            if (variant) {
                this.selectVariant(variant);
            }
        },
        selectVariant(variant) {
            if (!variant) {
                return;
            }

            this.selectedSize = variant.size;
            this.selectedVariantId = variant.id;
            this.quantity = Math.min(this.quantity, Math.max(1, Math.min(99, variant.stock)));
        },
        increaseQuantity() {
            this.quantity = Math.min(this.quantity + 1, 99, this.selectedVariant?.stock ?? 1);
        },
        decreaseQuantity() {
            this.quantity = Math.max(this.quantity - 1, 1);
        },
        money(value) {
            return formatCurrency(value);
        },
    };
});

Alpine.data('checkoutForm', () => ({
    values: { name: '', email: '', phone: '', address: '' },
    errors: {},
    completed: false,
    submit() {
        this.errors = validateCheckout(this.values);

        if (Object.keys(this.errors).length > 0) {
            this.$nextTick(() => document.querySelector('[aria-invalid="true"]')?.focus());

            return;
        }

        this.completed = true;
        Alpine.store('cart').clear();
    },
}));

Alpine.data('newsletterForm', () => ({
    submitted: false,
    error: '',
    submit(event) {
        const input = event.target.elements.newsletter_email;
        const email = input.value.trim();
        this.error = '';

        if (email === '') {
            this.error = 'Vui lòng nhập email.';
        } else if (email.length > 191) {
            this.error = 'Email không được dài quá 191 ký tự.';
        } else if (input.validity.typeMismatch) {
            this.error = 'Email chưa đúng định dạng.';
        }

        this.submitted = this.error === '';
    },
}));

window.Alpine = Alpine;
window.addEventListener('move:icons', () => window.requestAnimationFrame(refreshIcons));

Alpine.start();
refreshIcons();
