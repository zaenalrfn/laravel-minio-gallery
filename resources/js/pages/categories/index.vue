<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Category } from '@/types';
import { Button } from '@/components/ui/button';
import { Plus, Trash2, Edit } from 'lucide-vue-next';
import categoryRoutes from '@/routes/categories';
import Heading from '@/components/Heading.vue';

defineProps<{
    categories: { data: Category[] };
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Categories', href: categoryRoutes.index() },
        ],
    },
});

const deleteCategory = (id: string) => {
    if (confirm('Are you sure? This will delete all articles in this category.')) {
        router.delete(categoryRoutes.destroy({ category: id }).url);
    }
};
</script>

<template>
    <Head title="Categories" />

    <div class="p-4 space-y-6">
        <div class="flex items-center justify-between">
            <Heading title="Categories" description="Organize your articles by category" />
            <Button as-child size="sm">
                <Link :href="categoryRoutes.create().url">
                    <Plus class="w-4 h-4 mr-1" />
                    Add Category
                </Link>
            </Button>
        </div>

        <div class="bg-card border border-border rounded-xl overflow-hidden shadow-sm overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-muted/50 border-b border-border text-[10px] uppercase font-bold text-muted-foreground tracking-wider">
                    <tr>
                        <th class="px-6 py-3">Name</th>
                        <th class="px-6 py-3">Slug</th>
                        <th class="px-6 py-3">Articles</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    <tr v-for="cat in categories.data" :key="cat.id" class="hover:bg-muted/20 transition-colors">
                        <td class="px-6 py-3 font-medium text-sm">{{ cat.name }}</td>
                        <td class="px-6 py-3 text-xs text-muted-foreground">{{ cat.slug }}</td>
                        <td class="px-6 py-3 text-xs">
                            <span class="px-2 py-0.5 bg-secondary text-secondary-foreground rounded-full font-bold">
                                {{ cat.articles_count || 0 }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <Button variant="ghost" size="icon" as-child class="h-8 w-8">
                                    <Link :href="categoryRoutes.edit({ category: cat.id }).url">
                                        <Edit class="w-3.5 h-3.5" />
                                    </Link>
                                </Button>
                                <Button variant="ghost" size="icon" @click="deleteCategory(cat.id)" class="h-8 w-8">
                                    <Trash2 class="w-3.5 h-3.5 text-destructive" />
                                </Button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="categories.data.length === 0">
                        <td colspan="4" class="px-6 py-12 text-center text-xs text-muted-foreground italic">
                            No categories found. Create your first category to get started.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
