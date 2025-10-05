<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { index, create } from '@/routes/products';
import { Product, type BreadcrumbItem } from '@/types';
import { Head, Link, usePage } from '@inertiajs/vue3';

const props = defineProps<{
    products: Array<Product>,
}>();
const page = usePage();

console.log(props);

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Products',
        href: index().url,
    },
];
</script>

<template>
    <Head title="Products" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div v-if="page.props.flash.message" class="alert">
            {{ page.props.flash.message }}
        </div>
        <div class="p-4">
            <Link :href="create().url">
                <Button >Create product</Button>
            </Link>
        </div>
        <div>
            <table>
                <thead>
                    <tr>
                        <th class="border px-4 py-2">ID</th>
                        <th class="border px-4 py-2">Name</th>
                        <th class="border px-4 py-2">Price</th>
                        <th class="border px-4 py-2">Vat Price</th>
                        <th class="border px-4 py-2">Description</th>

                    </tr>
                </thead>
                <tbody>
                    <tr v-for="product in products" :key="product.id">
                        <td class="border px-4 py-2">{{ product.id }}</td>
                        <td class="border px-4 py-2">{{ product.name }}</td>
                        <td class="border px-4 py-2">{{ product.price }}</td>
                        <td class="border px-4 py-2">{{ product.vat_price }}</td>
                        <td class="border px-4 py-2">{{ product.description }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AppLayout>
</template>
