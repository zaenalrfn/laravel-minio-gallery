<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import categoryRoutes from '@/routes/categories';
import Heading from '@/components/Heading.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Categories', href: categoryRoutes.index() },
            { title: 'Create', href: categoryRoutes.create() },
        ],
    },
});

const form = useForm({
    name: '',
});

const submit = () => {
    form.post(categoryRoutes.store().url);
};
</script>

<template>
    <Head title="Create Category" />

    <div class="p-4 max-w-2xl space-y-6">
        <Heading title="Create Category" description="Add a new category to organize your articles" />

        <form @submit.prevent="submit" class="space-y-6 bg-card border border-border p-6 rounded-xl shadow-sm">
            <div class="space-y-2">
                <Label for="name">Category Name</Label>
                <Input 
                    id="name" 
                    v-model="form.name" 
                    placeholder="e.g. Technology, Lifestyle, News" 
                    :class="{'border-destructive': form.errors.name}"
                    autofocus
                />
                <p v-if="form.errors.name" class="text-xs text-destructive">{{ form.errors.name }}</p>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-border">
                <Button variant="outline" type="button" size="sm" @click="form.reset()" :disabled="form.processing">Reset</Button>
                <Button size="sm" :disabled="form.processing">
                    {{ form.processing ? 'Saving...' : 'Create Category' }}
                </Button>
            </div>
        </form>
    </div>
</template>
