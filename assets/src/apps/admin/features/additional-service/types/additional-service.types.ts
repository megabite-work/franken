export type AdditionalServiceCreateType = {
  announcement_type: "estate";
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
  image: string;
  price: string;
  type: "management";
  sort?: number;
  is_active?: boolean;
};
