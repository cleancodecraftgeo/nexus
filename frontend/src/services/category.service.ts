import { api } from "./api";
import type { Category } from "@/types/Category";

export const CategoryService = {
    async getCategories(): Promise<{ categories: Category[] }> {
        const response = await api.get<{ categories: Category[] }>("/categories");

        return response.data;
    },
};
