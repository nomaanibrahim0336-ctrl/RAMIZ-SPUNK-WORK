export interface Category {
    id: number;
    name: string;
    slug: string;
    image: string | null;
    description: string | null;
}

export interface Product {
    id: number;
    category_id: number;
    name: string;
    slug: string;
    article_code: string;
    description: string | null;
    price: string;
    compare_price: string | null;
    image: string;
    images: string[] | null;
    colors: string[] | null;
    sizes: string[] | null;
    is_featured: boolean;
    is_new: boolean;
    stock: number;
    category?: Category;
}

export interface CartItem {
    key: string;
    product_id: number;
    name: string;
    slug: string;
    image: string;
    price: number;
    quantity: number;
    size: string | null;
    color: string | null;
}

export interface Customer {
    id: number;
    name: string;
    email: string | null;
    phone: string;
    alt_phone: string | null;
    whatsapp: string;
    house_number: string;
    street: string;
    city: string;
    province: string;
    orders_count?: number;
    total_spent?: string | null;
    created_at: string;
    updated_at: string;
}

export interface OrderItem {
    id: number;
    product_name: string;
    article_code: string | null;
    size: string | null;
    color: string | null;
    quantity: number;
    price: string;
}

export interface Order {
    id: number;
    order_number: string;
    customer_name: string;
    email: string | null;
    house_number: string;
    street: string;
    city: string;
    province: string;
    phone: string;
    alt_phone: string | null;
    whatsapp: string;
    subtotal: string;
    total: string;
    status: string;
    items: OrderItem[];
}

export interface Banner {
    id: number;
    type: 'hero' | 'promo';
    title: string;
    subtitle: string | null;
    image: string;
    cta_text: string | null;
    link: string | null;
    sort_order: number;
    is_active: boolean;
}

export interface PaginatedProducts {
    data: Product[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    links: Array<{ url: string | null; label: string; active: boolean }>;
}
