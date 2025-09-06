import { Category } from "@/apps/admin/types/category";

export type FileType = {
  url: string;
  title: string;
  subtype: string;
};

export type AnnouncementAddressType = {
  flat: string;
  home: string;
  region: string;
  street: string;
  district: string;
};

export type AnnouncementViewType = {
  id: number;
  slug: string;
  price: {
    usd: number;
    uzs: number;
  };
  currency: string;
  images: Array<FileType>;
  videos: Array<FileType>;
  address: AnnouncementAddressType;
  location: {
    longitude: number;
    latitude: number;
  };
  views: number;
  status: string;
  status_name: string;
  price_options: string[];
  usage_days: number;
  allowed_days: number;
  user: {
    id: number;
    first_name: string;
    last_name: string;
    full_name: string;
    phone: string;
  };
  deal_type: string;
  category: Category;
  type: string;
  has_user_announcement_access: boolean;
  is_favorite: boolean;
  access_count: number;
  percentage: number;
  reserved_amount: number;
  fuel_type: string[];
  engine_size: number;
  engine_type: string;
  transmission: string;
  body_type: string;
  manufacturing_year: number;
  color: string;
  state: string;
  driven_km: number;
};
