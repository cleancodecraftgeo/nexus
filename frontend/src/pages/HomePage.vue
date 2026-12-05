<!-- <script setup lang="ts">
import { onMounted } from 'vue';
import { useProductStore } from '../stores/product.store';
import ProductCard from '@/components/ProductCard.vue';
import Breadcrumbs from '@/components/Breadcrumbs.vue';



const productStore = useProductStore();

  onMounted(async()=>{

    await productStore.fetchProducts();


  });
</script>


<template>
  <div>
    <h2>Home Page</h2>
    <Breadcrumbs />
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 xl:grid-cols-4 gap-6 mt-2">

  <ProductCard v-for="product in productStore.products" :key="product.id" :product="product" />

</div>

  </div>
</template> -->


<script setup lang="ts">
import { onMounted, ref } from 'vue';
import { RouterLink } from 'vue-router';
import { useProductStore } from '@/stores/product.store';
import ProductCard from '@/components/ProductCard.vue';
import {
    ArrowRight,
    Sparkles,
    Truck,
    ShieldCheck,
    Headphones,
    ShoppingBag,
} from 'lucide-vue-next';

const productStore = useProductStore();

const isLoading = ref(true);
const hasError = ref(false);

async function loadProducts() {
    isLoading.value = true;
    hasError.value = false;

    try {
        await productStore.fetchProducts();
    } catch (error) {
        console.error('Failed to load products:', error);
        hasError.value = true;
    } finally {
        isLoading.value = false;
    }
}

onMounted(loadProducts);
</script>

<template>
  <main class="min-h-screen bg-slate-50">

    <!-- Hero Section -->
    <section class="relative mx-auto max-w-7xl overflow-hidden px-4 pt-6 sm:px-6 lg:px-8">

      <div class="relative overflow-hidden rounded-3xl bg-slate-950 px-6 py-16 text-white sm:px-12 lg:px-16 lg:py-24">

        <!-- Decorative background -->
        <div class="pointer-events-none absolute -right-20 -top-32 h-96 w-96 rounded-full bg-amber-500/20 blur-3xl">
        </div>
        <div class="pointer-events-none absolute -bottom-40 right-1/4 h-80 w-80 rounded-full bg-blue-500/20 blur-3xl">
        </div>

        <div class="relative grid items-center gap-12 lg:grid-cols-2">

          <!-- Hero content -->
          <div class="max-w-xl">

            <div
              class="mb-6 inline-flex items-center gap-2 rounded-full border border-amber-400/30 bg-amber-400/10 px-4 py-2 text-sm text-amber-300">
              <Sparkles :size="16" />
              Discover something new
            </div>

            <h1 class="text-4xl font-bold leading-tight tracking-tight sm:text-5xl lg:text-6xl">
              Everything you need.
              <span class="text-amber-400">One place.</span>
            </h1>

            <p class="mt-6 max-w-lg text-base leading-7 text-slate-300 sm:text-lg">
              Explore our collection of carefully selected products.
              Find what you love and make everyday shopping easier.
            </p>

            <div class="mt-9 flex flex-wrap gap-4">

              <RouterLink to="/products"
                class="inline-flex items-center gap-2 rounded-xl bg-amber-400 px-6 py-3.5 font-semibold text-slate-950 transition hover:bg-amber-300">
                Shop now
                <ArrowRight :size="18" />
              </RouterLink>

              <RouterLink to="/products"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-600 px-6 py-3.5 font-medium text-white transition hover:border-white hover:bg-white/10">
                Explore products
              </RouterLink>

            </div>
          </div>

          <!-- Hero visual -->
          <div class="relative hidden min-h-[320px] items-center justify-center lg:flex">

            <div class="absolute h-72 w-72 rounded-full border border-white/10"></div>
            <div class="absolute h-56 w-56 rounded-full border border-white/10"></div>

            <div
              class="relative flex h-48 w-48 items-center justify-center rounded-[2.5rem] border border-amber-300/30 bg-gradient-to-br from-amber-300 to-amber-600 shadow-2xl shadow-amber-500/20">
              <ShoppingBag :size="92" :stroke-width="1.2" class="text-slate-950" />
            </div>

            <div
              class="absolute right-0 top-8 rounded-2xl border border-white/10 bg-white/10 p-4 shadow-xl backdrop-blur-md">
              <Sparkles class="mb-2 text-amber-400" :size="22" />
              <p class="text-sm font-semibold">New arrivals</p>
              <p class="text-xs text-slate-300">Explore the latest</p>
            </div>

            <div
              class="absolute bottom-8 left-0 rounded-2xl border border-white/10 bg-white/10 p-4 shadow-xl backdrop-blur-md">
              <p class="text-xs text-slate-300">Your shopping destination</p>
              <p class="mt-1 font-semibold text-amber-300">Welcome to Nexus</p>
            </div>

          </div>
        </div>
      </div>
    </section>

    <!-- Benefits -->
    <section class="mx-auto grid max-w-7xl grid-cols-1 gap-4 px-4 py-10 sm:grid-cols-3 sm:px-6 lg:px-8">

      <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5">
        <div class="rounded-xl bg-amber-100 p-3 text-amber-700">
          <Truck :size="23" />
        </div>
        <div>
          <h3 class="font-semibold text-slate-900">Convenient Shopping</h3>
          <p class="mt-1 text-sm text-slate-500">A smooth shopping experience</p>
        </div>
      </div>

      <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5">
        <div class="rounded-xl bg-emerald-100 p-3 text-emerald-700">
          <ShieldCheck :size="23" />
        </div>
        <div>
          <h3 class="font-semibold text-slate-900">Secure Checkout</h3>
          <p class="mt-1 text-sm text-slate-500">Shop with confidence</p>
        </div>
      </div>

      <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5">
        <div class="rounded-xl bg-blue-100 p-3 text-blue-700">
          <Headphones :size="23" />
        </div>
        <div>
          <h3 class="font-semibold text-slate-900">Customer Support</h3>
          <p class="mt-1 text-sm text-slate-500">We're here to help</p>
        </div>
      </div>

    </section>

    <!-- Products Section -->
    <section class="mx-auto max-w-7xl px-4 pb-20 pt-8 sm:px-6 lg:px-8">

      <div class="mb-8 flex flex-wrap items-end justify-between gap-4">

        <div>
          <p class="mb-2 text-sm font-semibold uppercase tracking-widest text-amber-600">
            Our collection
          </p>

          <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
            Featured Products
          </h2>

          <p class="mt-2 text-slate-500">
            Find something you'll love.
          </p>
        </div>

        <RouterLink to="/products"
          class="group inline-flex items-center gap-2 font-semibold text-slate-700 transition hover:text-amber-600">
          View all products
          <ArrowRight :size="18" class="transition group-hover:translate-x-1" />
        </RouterLink>

      </div>

      <!-- Loading -->
      <div v-if="isLoading" class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

        <div v-for="n in 8" :key="n" class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
          <div class="aspect-square animate-pulse bg-slate-200"></div>
          <div class="space-y-3 p-5">
            <div class="h-4 w-3/4 animate-pulse rounded bg-slate-200"></div>
            <div class="h-4 w-1/2 animate-pulse rounded bg-slate-200"></div>
            <div class="h-8 w-1/3 animate-pulse rounded bg-slate-200"></div>
          </div>
        </div>

      </div>

      <!-- Error -->
      <div v-else-if="hasError" class="rounded-2xl border border-red-200 bg-red-50 px-6 py-12 text-center">

        <p class="font-semibold text-red-700">
          Products could not be loaded.
        </p>

        <button type="button" @click="loadProducts"
          class="mt-5 rounded-xl bg-slate-900 px-5 py-2.5 font-medium text-white transition hover:bg-slate-700">
          Try again
        </button>

      </div>

      <!-- Products -->
      <div v-else-if="productStore.products.length > 0"
        class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

        <ProductCard v-for="product in productStore.products" :key="product.id" :product="product" />

      </div>

      <!-- Empty -->
      <div v-else class="rounded-2xl border border-slate-200 bg-white px-6 py-16 text-center">

        <ShoppingBag :size="42" class="mx-auto text-slate-300" />

        <h3 class="mt-4 text-xl font-semibold text-slate-900">
          No products available
        </h3>

        <p class="mt-2 text-slate-500">
          Please check back later.
        </p>

      </div>

    </section>

  </main>
</template>
