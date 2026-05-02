<script setup lang="ts">
import { Head, useForm, Deferred, setLayoutProps } from '@inertiajs/vue3';
import { Article, Category } from '@/types';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
import articleRoutes from '@/routes/articles';
import Heading from '@/components/Heading.vue';

const props = defineProps<{
    article: { data: Article };
    categories?: { data: Category[] };
}>();

// Dynamic breadcrumbs using setLayoutProps to avoid hoisting issues with props
setLayoutProps({
    breadcrumbs: [
        { title: 'Articles', href: articleRoutes.index() },
        { title: 'Edit', href: articleRoutes.edit({ article: props.article.data.id }) },
    ],
});

const form = useForm({
    _method: 'put',
    category_id: props.article.data.category?.id || '',
    title: props.article.data.title,
    content: props.article.data.content,
    image: null as File | null,
});

const submit = () => {
    form.post(articleRoutes.update({ article: props.article.data.id }).url);
};

const handleFileChange = (e: Event) => {
    const target = e.target as HTMLInputElement;
    if (target.files?.length) {
        form.image = target.files[0];
    }
};
</script>

<template>
    <Head title="Edit Article" />

    <div class="p-4 max-w-4xl space-y-6">
        <Heading title="Edit Article" description="Update the information for your article" />

        <form @submit.prevent="submit" class="space-y-6 bg-card border border-border p-6 rounded-xl shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <Label for="title">Title</Label>
                    <Input 
                        id="title" 
                        v-model="form.title" 
                        placeholder="Enter article title" 
                        :class="{'border-destructive': form.errors.title}"
                    />
                    <p v-if="form.errors.title" class="text-xs text-destructive">{{ form.errors.title }}</p>
                </div>

                <div class="space-y-2">
                    <Label for="category">Category</Label>
                    <Deferred data="categories">
                        <template #fallback>
                            <div class="h-9 w-full animate-pulse bg-muted rounded-md border border-border"></div>
                        </template>

                        <Select v-model="form.category_id">
                            <SelectTrigger :class="{'border-destructive': form.errors.category_id}">
                                <SelectValue placeholder="Select a category" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem v-for="cat in categories?.data" :key="cat.id" :value="cat.id">
                                    {{ cat.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </Deferred>
                    <p v-if="form.errors.category_id" class="text-xs text-destructive">{{ form.errors.category_id }}</p>
                </div>
            </div>

            <div class="space-y-2">
                <Label for="content">Content</Label>
                <Textarea 
                    id="content" 
                    v-model="form.content" 
                    placeholder="Write your article content here..." 
                    class="min-h-[200px]"
                    :class="{'border-destructive': form.errors.content}"
                />
                <p v-if="form.errors.content" class="text-xs text-destructive">{{ form.errors.content }}</p>
            </div>

            <div class="space-y-4">
                <Label>Current Image</Label>
                <div v-if="article.data.image" class="w-40 aspect-video rounded-lg overflow-hidden border border-border">
                    <img :src="articleRoutes.image({ article: article.data.id }).url" class="object-cover w-full h-full" alt="Current image" />
                </div>
                <p v-else class="text-xs text-muted-foreground italic">No image currently uploaded.</p>

                <div class="space-y-2">
                    <Label for="image">Change Image (Optional)</Label>
                    <Input 
                        id="image" 
                        type="file" 
                        accept="image/*"
                        @change="handleFileChange"
                        :class="{'border-destructive': form.errors.image}"
                    />
                    <p class="text-[10px] text-muted-foreground">Max size: 2MB. Leave blank to keep current image.</p>
                    <p v-if="form.errors.image" class="text-sm text-destructive">{{ form.errors.image }}</p>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-border">
                <Button variant="outline" type="button" size="sm" @click="form.reset()" :disabled="form.processing">Reset</Button>
                <Button size="sm" :disabled="form.processing">
                    {{ form.processing ? 'Updating...' : 'Update Article' }}
                </Button>
            </div>
        </form>
    </div>
</template>
