export enum TariffBillingCycle {
  MONTHLY = "month",
  YEARLY = "yearl",
  DAILY = "dail",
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
  billing_cycle: TariffBillingCycle;
  type: TariffType;
  is_active: boolean;
  expires_at: string;
};

export type TariffCreateType = {
  title: string;
  limit: number;
  price: number;
  sale: number;
  billing_cycle?: TariffBillingCycle;
  type: TariffType;
  expires_at: string;
  is_active: boolean;
};

export type FormValues = Partial<TariffCreateType>;
