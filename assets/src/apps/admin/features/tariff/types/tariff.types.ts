import { NullToOptional } from "@/apps/admin/types/node";

export enum TariffBillingCycle {
  MONTHLY = "month",
  YEARLY = "year",
  DAILY = "day",
}

export enum TariffType {
  VIEW = "view",
  POST = "post",
  TOP = "top",
  BASE = "base",
}

export type Tariff = {
  id: number;
  title: {
    ru: string;
    uz: string;
    uzc: string;
  };
  limit: number;
  price: number;
  sale: number;
  billingCycle: TariffBillingCycle;
  type: TariffType;
  isActive: boolean;
  expiresAt: {
    date: string;
    timezone_type: number;
    timezone: string;
  };
};

export type TariffCreateType = {
  title: string | null;
  limit: number | null;
  price: number;
  sale: number | null;
  billing_cycle?: TariffBillingCycle | null;
  type: TariffType;
  expires_at: string | null;
  is_active: boolean | null;
};

export type FormValues = Omit<
  Partial<NullToOptional<TariffCreateType>>,
  "expires_at"
> & {
  expires_at?: number;
};

// export type FormValues = Omit<Partial<TariffCreateType>, "expires_at"> & {
//   expires_at?: number;
// };
