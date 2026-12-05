<script setup lang="ts">
import { useCartStore } from '@/stores/cart.store';
import { RouterLink,   useRouter } from 'vue-router';
import {Heart, Menu,  ShoppingCart, User} from "lucide-vue-next"
import { ref,computed, onMounted, watch } from 'vue';
import MobileMenu from './Navbar/MobileMenu.vue';
import { useAuthStore } from '@/stores/auth.store';
import { useI18n } from 'vue-i18n';
import { useCurrencyStore, type Currency } from '@/stores/currency.store.ts';
import { useCategoryStore } from "@/stores/category.store";

const {t,locale} = useI18n()
const cartStore = useCartStore();
const isMenuOpen = ref<boolean>(false);
const authStore = useAuthStore()
const router = useRouter()
const currencyStore = useCurrencyStore();
const categoryStore = useCategoryStore();
const isCategoryMenuOpen = ref(false);
const activeCategoryId = ref<string | null>(null);

  const activeCategory = computed(() =>
    categoryStore.categories.find(
      category => category.id === activeCategoryId.value
    ) ?? null
);

function openCategoryMenu() {
    isCategoryMenuOpen.value = true;

    if (!activeCategoryId.value && categoryStore.categories.length > 0) {
        activeCategoryId.value = categoryStore.categories[0]?.id ?? null;
    }
}

function closeCategoryMenu() {
    isCategoryMenuOpen.value = false;
}

function setActiveCategory(categoryId: string) {
    activeCategoryId.value = categoryId;
}
  //  category menu ends
const navbarLinks = computed(()=> [
  {label: t('nav.home'), path: '/'},
  {label: t('nav.category'), path: '/products'},
  {label: t('nav.collection'), path: '/products'},
  {label: t('nav.contact'), path: '/products'},
])

const toggleMenu = ():void=>{
    isMenuOpen.value=!isMenuOpen.value

}

async function logout(){
  await authStore.logout()

  await router.push('/login')
}


// const savedLocale = localStorage.getItem('locale')

// if (savedLocale === 'en' || savedLocale === 'az' || savedLocale === 'ge') {
//   locale.value = savedLocale
// }
const supportedLocales = ['en', 'az', 'ru', 'ka'] as const
type SupportedLocale = typeof supportedLocales[number]

const savedLocale = localStorage.getItem('locale') as SupportedLocale | null
if (savedLocale && supportedLocales.includes(savedLocale)) {
  locale.value = savedLocale
}

function changeLocale(event: Event) {
  const value = (event.target as HTMLSelectElement).value as SupportedLocale
  locale.value = value
  localStorage.setItem('locale', value)
}

watch(
  () => currencyStore.currency,
  (newValue, oldValue) => {
    console.log(`watch: ${oldValue} -> ${newValue}`)
  }
);

onMounted(async () => {
 await categoryStore.fetchCategories();

  console.log('categories: ', categoryStore.categories);
})
</script>

<template>

  <header class="relative ">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 bg-slate-950 text-amber-50
      rounded-lg">
      <!-- left side -->
      <div class="  text-xl font-bold tracking-wide">
        <RouterLink to="/">Nexus</RouterLink>
      </div>
      <!-- left side ends-->
      <!-- center -->

      <div class="hidden md:flex items-center gap-x-8">

        <RouterLink to="/" class="text-sm md:text-base font-medium text-slate-300 hover:text-white transition">
          {{ t('nav.home') }}
        </RouterLink>

        <!-- Category MegaMenu -->
        <div class="relative" @mouseenter="openCategoryMenu" @mouseleave="closeCategoryMenu">
          <button type="button" @click="isCategoryMenuOpen ? closeCategoryMenu() : openCategoryMenu()"
            @focus="openCategoryMenu" @keydown.esc.prevent="closeCategoryMenu" :aria-expanded="isCategoryMenuOpen"
            aria-controls="category-mega-menu"
            class="text-sm md:text-base font-medium text-slate-300 hover:text-white transition">
            {{ t('nav.category') }}
          </button>

          <!-- Dropdown -->
          <div v-if="isCategoryMenuOpen" id="category-mega-menu"
            class="absolute left-1/2 top-full z-50 w-[min(760px,calc(100vw-3rem))] -translate-x-1/2 pt-3">
            <div
              class="grid grid-cols-[220px_1fr] overflow-hidden rounded-xl border border-slate-700 bg-slate-950 shadow-2xl">

              <!-- Left: Parent categories -->
              <div class="border-r border-slate-700 p-4">

                <p class="mb-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                  Categories
                </p>

                <div v-if="categoryStore.loading" class="text-sm text-slate-400">
                  Loading categories...
                </div>

                <div v-else-if="categoryStore.error" class="text-sm text-red-400">
                  {{ categoryStore.error }}
                </div>

                <div v-else class="space-y-1">

                  <button v-for="category in categoryStore.categories" :key="category.id" type="button"
                    @mouseenter="setActiveCategory(category.id)" @focus="setActiveCategory(category.id)"
                    @click="setActiveCategory(category.id)" :class="activeCategoryId === category.id
                                ? 'bg-slate-800 text-white'
                                : 'text-slate-300 hover:bg-slate-800 hover:text-white'"
                    class="flex w-full items-center justify-between rounded-lg px-3 py-2.5 text-left text-sm transition">
                    {{ category.name }}

                    <span class="text-slate-500">›</span>
                  </button>

                </div>
              </div>

              <!-- Right: Child categories -->
              <div class="p-6">

                <template v-if="activeCategory">

                  <h3 class="mb-4 text-lg font-semibold text-white">
                    {{ activeCategory.name }}
                  </h3>

                  <div v-if="activeCategory.children.length > 0" class="grid grid-cols-2 gap-3">

                    <RouterLink v-for="child in activeCategory.children" :key="child.id" to="/products"
                      @click="closeCategoryMenu"
                      class="rounded-lg p-3 text-sm text-slate-300 transition hover:bg-slate-800 hover:text-white">
                      {{ child.name }}
                    </RouterLink>

                  </div>

                  <p v-else class="text-sm text-slate-400">
                    No subcategories available.
                  </p>

                </template>

                <p v-else class="text-sm text-slate-400">
                  Select a category.
                </p>

              </div>

            </div>
          </div>
        </div>

        <RouterLink to="/products" class="text-sm md:text-base font-medium text-slate-300 hover:text-white transition">
          {{ t('nav.collection') }}
        </RouterLink>

        <RouterLink to="/products" class="text-sm md:text-base font-medium text-slate-300 hover:text-white transition">
          {{ t('nav.contact') }}
        </RouterLink>

      </div>

      <!-- center ends-->
      <!-- right side -->

      <div class="hidden md:flex items-center gap-x-4   text-slate-300">
        <label for="language-select" class="sr-only">
          Language
        </label>

        <select id="language-select" v-model="locale" @change="changeLocale"
          class="bg-slate-900 text-white border border-slate-700 rounded px-2 py-1 text-sm">
          <option value="en">EN</option>
          <option value="az">AZ</option>
          <option value="ru">RU</option>
          <option value="ka">KA</option>
        </select>

        <!-- //currency -->
        <div class="flex flex-col">
          <label for="currency-select">Valyuta</label>
          <select id="currency-select" :value="currencyStore.currency"
            @change="currencyStore.setCurrency(($event.target as HTMLSelectElement).value as Currency)">
            <option value="USD">USD</option>
            <option value="EUR">EUR</option>
            <option value="GEL">GEL</option>
          </select>
        </div>

        <RouterLink to="/cart">
          <Heart :size="20" class="cursor-pointer text-slate-300 transition hover:text-white" />
        </RouterLink>



        <RouterLink to="/cart" class="relative">
          <ShoppingCart :size="20" class="cursor-pointer text-slate-300 transition hover:text-white" />
          <span v-if="cartStore.cartCount>0"
            class="absolute -top-2 -right-2 bg-blue-500 text-white text-xs w-4 h-4 rounded-full flex items-center justify-center">
            {{ cartStore.cartCount }}
          </span>
        </RouterLink>


        <RouterLink to="/profile">
          <User :size="20" class="cursor-pointer text-slate-300 transition hover:text-white" />
        </RouterLink>

        <div class="flex items-center gap-4">
          <template v-if="!authStore.isAuthenticated">
            <RouterLink to="/login" class="hover:opacity-70">
              {{ t('nav.login') }}
            </RouterLink>

            <RouterLink to="/register" class="hover:opacity-70">
              {{ t('nav.register') }}
            </RouterLink>


          </template>

          <template v-else>
            <span>{{authStore.user?.name}}</span>
            <button type="button" @click="logout" class="hover:opacity-70">{{t('nav.logout')}}</button>
          </template>

        </div>

      </div>
      <!-- right side ends-->
      <!-- right side mobile -->
      <div class="md:hidden relative">

        <button type="button" aria-label="Open Menu" @click="toggleMenu">
          <Menu :size="22" />
        </button>

      </div>

      <!-- right side mobile ends-->
    </nav>

    <MobileMenu :is-open="isMenuOpen" :links="navbarLinks" @close="isMenuOpen=false" />
  </header>
</template>
