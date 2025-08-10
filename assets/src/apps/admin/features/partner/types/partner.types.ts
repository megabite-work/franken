import { AdditionalServiceType } from "../../additional-service/types/additional-service.types";

export type PartnerServiceType = "estate" | "car";

export type PartnerType = {
  id: number;
  fullName: string;
  services: AdditionalServiceType[];
  count: number;
  acceptedCount: number;
  rejectedCount: number;
  sum: number;
  commission: number;
  isActive: boolean;
};

export type PartnerCreateType = {
  services: number[];
  full_name: string;
  login?: string;
  password?: string;
  password_confirmation?: string;
  is_active?: boolean;
};

export type PartnerUpdateType = Omit<
  PartnerCreateType,
  "password" | "password_confirmation"
>;

export type FormValues = Omit<PartnerCreateType, "services"> & {
  type: PartnerServiceType;
  services: string[];
};
