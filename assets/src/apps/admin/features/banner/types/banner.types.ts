export type Banner = {
  id: number;
  title: string;
  image: string;
  link: string;
  sort: number;
  is_active: boolean;
  created_at: string;
};

export type BannerCreateType = {
  title: string;
  link: string;
  image: string;
  sort?: number;
  is_active: boolean;
};

export type FormValues = BannerCreateType & {};
