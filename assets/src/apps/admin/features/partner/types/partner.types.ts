import { AdditionalServiceType } from "../../additional-service/types/additional-service.types";

export type PartnerServiceType = "estate" | "car";

export type PartnerType = {
  id: number;
  full_name: string;
  services: AdditionalServiceType[];
  count: number;
  accepted_count: number;
  rejected_count: number;
  sum: number;
  commission: number;
  is_active: boolean;
};

export type PartnerCreateType = {
  services: number[];
  full_name: string;
  login: string;
  password: string;
  password_confirmation: string;
  is_active?: boolean;
};

export type PartnerUpdateType = PartnerCreateType;

export type FormValues = Omit<PartnerCreateType, "services"> & {
  type: PartnerServiceType;
  services: string[];
};
