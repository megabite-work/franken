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
  image: string;
  price: string | number;
  type: string;
  sort?: number;
  is_active?: boolean;
};

export type AdditionalServiceType = {
  id: number;
  announcementType: string;
  title: {
    uz: string;
    ru?: string;
    uzc?: string;
  };
  image: string;
  description: {
    uz: string;
    ru?: string;
    uzc?: string;
  };
  price: number;
  priceOption: string | null;
  type: string;
  typeName: string;
  sort: number;
  isActive: boolean;
};

export type FormValues = AdditionalServiceCreateType;
