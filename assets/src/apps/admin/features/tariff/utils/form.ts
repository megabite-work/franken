import { z, ZodType } from "zod";
import {
  FormValues,
  TariffBillingCycle,
  TariffType,
} from "../types/tariff.types";

export const getFormDialogTitle = (type?: TariffType) => {
  if (type === TariffType.BASE) {
    return {
      create: "Yangi paket qo’shish",
      edit: "Joriy paketni o’zgartirish",
    };
  }

  if (type === TariffType.VIEW) {
    return {
      create: "Paketsiz e’lon qo’shish",
      edit: "Paketsiz e’lon ko’rishni o’zgartirish",
    };
  }

  if (type === TariffType.POST) {
    return {
      create: "Yangi tarif qo’shish",
      edit: "Joriy tarifni o’zgartirish",
    };
  }

  return {
    create: "Yangi TOP qo’shish",
    edit: "Joriy TOPni o’zgartirish",
  };
};

export const validationSchema: ZodType<FormValues> = z
  .object({
    title: z.string().optional(),
    limit: z.number().optional(),
    billing_cycle: z.nativeEnum(TariffBillingCycle).optional(),
    type: z.nativeEnum(TariffType).optional(),
    price: z.number().min(1),
    sale: z.number().optional(),
    expires_at: z.string().optional(),
    is_active: z.boolean().optional(),
  })
  .superRefine((data, ctx) => {
    if (
      data.type === TariffType.BASE &&
      (!data.title || data.title.trim() === "")
    ) {
      ctx.addIssue({
        path: ["title"],
        code: z.ZodIssueCode.custom,
        message: "Required",
      });
    }

    if (data.type === TariffType.POST && !data.limit) {
      ctx.addIssue({
        path: ["limit"],
        code: z.ZodIssueCode.custom,
        message: "Required",
      });
    }

    if (
      (data.type === TariffType.POST || data.type === TariffType.TOP) &&
      (!data.billing_cycle || data.billing_cycle === undefined)
    ) {
      ctx.addIssue({
        path: ["billing_cycle"],
        code: z.ZodIssueCode.custom,
        message: "Required",
      });
    }

    if (
      (data.type === TariffType.BASE ||
        data.type === TariffType.POST ||
        data.type === TariffType.TOP) &&
      (!data.expires_at || data.expires_at.trim() === "")
    ) {
      ctx.addIssue({
        path: ["expires_at"],
        code: z.ZodIssueCode.custom,
        message: "Required",
      });
    }
  });
