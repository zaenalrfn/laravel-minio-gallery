<script setup lang="ts">
import { Head, Link, setLayoutProps } from '@inertiajs/vue3';
import { Article } from '@/types';
import { Button } from '@/components/ui/button';
import { Calendar, Tag, User as UserIcon, ArrowLeft, Edit } from 'lucide-vue-next';
import articleRoutes from '@/routes/articles';

const props = defineProps<{
    article: { data: Article };
}>();

// Dynamic breadcrumbs using setLayoutProps to avoid hoisting issues with props
setLayoutProps({
    breadcrumbs: [
        { title: 'Articles', href: articleRoutes.index() },
        { title: props.article.data.title, href: articleRoutes.show({ article: props.article.data.id }) },
    ],
});
</script>

<template>
    <Head :title="article.data.title" />

    <div class="p-4 max-w-4xl space-y-6">
        <div class="flex items-center justify-between">
            <Button variant="ghost" size="sm" as-child>
                <Link :href="articleRoutes.index().url">
                    <ArrowLeft class="w-4 h-4 mr-1" />
                    Back to Articles
                </Link>
            </Button>
            <Button variant="outline" size="sm" as-child>
                <Link :href="articleRoutes.edit({ article: article.data.id }).url">
                    <Edit class="w-4 h-4 mr-1" />
                    Edit Article
                </Link>
            </Button>
        </div>

        <article class="bg-card border border-border rounded-xl overflow-hidden shadow-sm">
            <div v-if="article.data.image" class="aspect-video w-full bg-muted">
                <img :src="articleRoutes.image({ article: article.data.id }).url" class="w-full h-full object-cover" :alt="article.data.title" />
            </div>

            <div class="p-6">
                <div class="flex flex-wrap items-center gap-4 mb-4 text-[10px] text-muted-foreground uppercase font-bold tracking-wider">
                    <div class="flex items-center gap-1">
                        <Tag class="w-3 h-3" />
                        <span>{{ article.data.category?.name }}</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <UserIcon class="w-3 h-3" />
                        <span>{{ article.data.user?.name }}</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <Calendar class="w-3 h-3" />
                        <span>{{ article.data.created_at }}</span>
                    </div>
                </div>

                <h1 class="text-3xl font-extrabold mb-6 tracking-tight text-foreground">
                    {{ article.data.title }}
                </h1>

                <div class="prose prose-sm dark:prose-invert max-w-none">
                    <div class="whitespace-pre-wrap leading-relaxed text-sm text-card-foreground/90">
                        {{ article.data.content }}
                    </div>
                </div>
            </div>
        </article>
    </div>
</template>
