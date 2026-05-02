<script setup lang="ts">
import { Head, useForm, setLayoutProps } from '@inertiajs/vue3';
import { Category } from '@/types';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import categoryRoutes from '@/routes/categories';
import Heading from '@/components/Heading.vue';

const props = defineProps<{
    category: { data: Category };
}>();

// Dynamic breadcrumbs using setLayoutProps to avoid hoisting issues with props
setLayoutProps({
    breadcrumbs: [
        { title: 'Categories', href: categoryRoutes.index() },
        { title: 'Edit', href: categoryRoutes.edit({ category: props.category.data.id }) },
    ],
});

const form = useForm({
    name: props.category.data.name,
});

const submit = () => {
    form.put(categoryRoutes.update({ category: props.category.data.id }).url);
};
</script>

<template>
    <Head title="Edit Category" />

    <div class="p-4 max-w-2xl space-y-6">
        <Heading title="Edit Category" description="Update the name and details of your category" />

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
                <p class="text-[10px] text-muted-foreground italic">Note: Changing the name will also update the URL slug.</p>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-border">
                <Button variant="outline" type="button" size="sm" @click="form.reset()" :disabled="form.processing">Reset</Button>
                <Button size="sm" :disabled="form.processing">
                    {{ form.processing ? 'Updating...' : 'Update Category' }}
                </Button>
            </div>
        </form>
    </div>
</template>
