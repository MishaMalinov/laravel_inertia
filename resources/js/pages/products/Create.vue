<script setup lang="ts">
import Input from '@/components/ui/input/Input.vue';
import Label from '@/components/ui/label/Label.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { create , index} from '@/routes/products';
import { type BreadcrumbItem } from '@/types';
import { Form, Head, useForm } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: "Products",
        href: index().url,
    },
    {
        title: 'Create Product',
        href: create().url,
    },
];

const form = useForm({
    name: '',
    price: '',
    description: '',
});

const submit = () => {
    form.post('/products', {
        onSuccess: () => {
            form.reset();
        },
    });
};

</script>

<template>
    <Head title="Products" />

    <AppLayout :breadcrumbs="breadcrumbs">

        <div>
            <Form class="space-y-4" @submit.prevent="submit()">
                <div>
                    <Label for="name" />
                    <Input type="text" name="name" id="name" v-model="form.name"/>
                    <div v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</div>
                </div>
                <div>
                    <Label for="price" />
                    <Input type="number" name="price" id="price" v-model="form.price"/>
                    <div v-if="form.errors.price" class="text-red-500 text-sm mt-1">{{ form.errors.price }}</div>
                </div>
                <div>
                    <Label for="description" />
                    <Input type="text" name="description" id="description" v-model="form.description"/>
                    <div v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</div>

                </div>
                <div>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded">Create Product</button>
                </div>
            </Form>
        </div>
    </AppLayout>
</template>
