export type AdditionalServiceCreateType = {
  announcement_type: string;
  title: {
    uz: string;
    ru?: string;
    uzc?: string;
  };
  description: {
    uz: string;
    ru?: string;
    uzc?: string;
  };
  image?: string;
  price: string;
  type: string;
  sort?: number;
  is_active?: boolean;
};
