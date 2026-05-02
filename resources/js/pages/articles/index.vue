<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Article } from '@/types';
import { Button } from '@/components/ui/button';
import { Plus, Trash2, Edit, Eye } from 'lucide-vue-next';
import articleRoutes from '@/routes/articles';
import Heading from '@/components/Heading.vue';

const props = defineProps<{
    articles: { data: Article[] };
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Articles', href: articleRoutes.index() },
        ],
    },
});

const deleteArticle = (id: string) => {
    if (confirm('Are you sure you want to delete this article?')) {
        router.delete(articleRoutes.destroy({ article: id }).url);
    }
};
</script>

<template>
    <Head title="Articles" />

    <div class="p-4 space-y-6">
        <div class="flex items-center justify-between">
            <Heading title="Articles" description="Manage your blog articles and publications" />
            <Button as-child size="sm">
                <Link :href="articleRoutes.create().url">
                    <Plus class="w-4 h-4 mr-1" />
                    Create Article
                </Link>
            </Button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            <div 
                v-for="article in articles.data" 
                :key="article.id"
                class="bg-card border border-border rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow group flex flex-col"
            >
                <div class="aspect-video bg-muted relative overflow-hidden shrink-0">
                    <img 
                        v-if="article.image" 
                        :src="articleRoutes.image({ article: article.id }).url" 
                        class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-300"
                        alt="Article image"
                    />
                    <div v-else class="w-full h-full flex items-center justify-center text-muted-foreground">
                        No Image
                    </div>
                    <div class="absolute top-2 right-2 flex gap-1">
                        <span class="px-2 py-1 bg-background/80 backdrop-blur-sm text-[10px] uppercase font-bold rounded-md border border-border">
                            {{ article.category?.name }}
                        </span>
                    </div>
                </div>
                
                <div class="p-4 flex flex-col flex-1">
                    <h3 class="text-base font-bold line-clamp-1 mb-1 group-hover:text-primary transition-colors">
                        {{ article.title }}
                    </h3>
                    <p class="text-xs text-muted-foreground line-clamp-2 mb-4 flex-1">
                        {{ article.content }}
                    </p>
                    
                    <div class="flex items-center justify-between pt-3 border-t border-border mt-auto">
                        <span class="text-[10px] text-muted-foreground">
                            By {{ article.user?.name || 'Unknown' }}
                        </span>
                        <div class="flex items-center gap-1">
                            <Button variant="ghost" size="icon" as-child class="h-8 w-8">
                                <Link :href="articleRoutes.show({ article: article.id }).url">
                                    <Eye class="w-3.5 h-3.5" />
                                </Link>
                            </Button>
                            <Button variant="ghost" size="icon" as-child class="h-8 w-8">
                                <Link :href="articleRoutes.edit({ article: article.id }).url">
                                    <Edit class="w-3.5 h-3.5" />
                                </Link>
                            </Button>
                            <Button variant="ghost" size="icon" @click="deleteArticle(article.id)" class="h-8 w-8">
                                <Trash2 class="w-3.5 h-3.5 text-destructive" />
                            </Button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="articles.data.length === 0" class="text-center py-20 bg-muted/20 rounded-xl border border-dashed border-border">
            <p class="text-sm text-muted-foreground">No articles yet. Start by creating one!</p>
            <Button variant="link" as-child class="mt-2 text-xs">
                <Link :href="articleRoutes.create().url">Create your first article</Link>
            </Button>
        </div>
    </div>
</template>
