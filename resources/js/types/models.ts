export interface Category {
    id: string;
    name: string;
    slug: string;
    articles_count?: number;
    created_at?: string;
}

export interface Article {
    id: string;
    title: string;
    slug: string;
    content: string;
    image: string | null;
    category?: Category;
    user?: {
        id: string;
        name: string;
    };
    created_at: string;
    updated_at: string;
}
