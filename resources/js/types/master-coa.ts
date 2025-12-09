import { Category } from './category';

export interface MasterCoa {
  code: string;
  name: string;
  category_id: number;
  category: Category;
}
