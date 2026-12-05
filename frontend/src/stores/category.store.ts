import { defineStore } from "pinia";
import { CategoryService } from "@/services/category.service";
import type { Category } from "@/types/Category";

export const useCategoryStore = defineStore("categories", {
    state: () => ({
        categories: [] as Category[],
        loading: false,
        error: null as string | null,
    }),

    actions: {
        async fetchCategories() {
            try {
                this.loading = true;
                this.error = null;

                const response = await CategoryService.getCategories();

                this.categories = response.categories;
            } catch (error: unknown) {
                this.error = "Categories could not be fetched.";
                console.error(error);
            } finally {
                this.loading = false;
            }
        },
    },
});
