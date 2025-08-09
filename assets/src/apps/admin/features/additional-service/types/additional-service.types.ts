import { PROPERTY_TYPES, SERVICE_TYPES } from "@/apps/admin/constants/options";

export type AnnouncementType = (typeof PROPERTY_TYPES)[number]["value"];
export type ServiceType = (typeof SERVICE_TYPES)[number]["value"];

export type AdditionalServiceCreateType = {
  announcement_type: AnnouncementType;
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
  type: ServiceType | null;
  sort?: number;
  is_active?: boolean;
};

export type AdditionalServiceType = {
  id: number;
  announcementType: AnnouncementType;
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
  price: string;
  priceOption: string | null;
  type: ServiceType | null;
  typeName: string;
  sort: number;
  isActive: boolean;
};

export type AdditionalServiceUpdateType = AdditionalServiceCreateType;

export type FormValues = AdditionalServiceCreateType;
