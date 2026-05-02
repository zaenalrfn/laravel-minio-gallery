<script setup lang="ts">
import { Head, useForm, Deferred } from '@inertiajs/vue3';
import { Category } from '@/types';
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

defineProps<{
    categories?: { data: Category[] };
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Articles', href: articleRoutes.index() },
            { title: 'Create', href: articleRoutes.create() },
        ],
    },
});

const form = useForm({
    category_id: '',
    title: '',
    content: '',
    image: null as File | null,
});

const submit = () => {
    form.post(articleRoutes.store().url);
};

const handleFileChange = (e: Event) => {
    const target = e.target as HTMLInputElement;
    if (target.files?.length) {
        form.image = target.files[0];
    }
};
</script>

<template>
    <Head title="Create Article" />

    <div class="p-4 max-w-4xl space-y-6">
        <Heading title="Create New Article" description="Fill in the details below to publish a new article" />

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

            <div class="space-y-2">
                <Label for="image">Featured Image</Label>
                <Input 
                    id="image" 
                    type="file" 
                    accept="image/*"
                    @change="handleFileChange"
                    :class="{'border-destructive': form.errors.image}"
                />
                <p class="text-[10px] text-muted-foreground">Max size: 2MB. Format: JPG, PNG, WEBP.</p>
                <p v-if="form.errors.image" class="text-xs text-destructive">{{ form.errors.image }}</p>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-border">
                <Button variant="outline" type="button" size="sm" @click="form.reset()" :disabled="form.processing">Reset</Button>
                <Button size="sm" :disabled="form.processing">
                    {{ form.processing ? 'Saving...' : 'Publish Article' }}
                </Button>
            </div>
        </form>
    </div>
</template>
