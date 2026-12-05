export interface Category {
  id: string;
  name: string;
  slug: string;
  parent_id: string;
  children: Category[];
}
