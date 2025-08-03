import { z, ZodType } from "zod";
import { FormValues } from "../types/additional-service.types";

export const validationSchema: ZodType<FormValues> = z.object({
  type: z.string().min(1),
  announcement_type: z.string().min(1),
  title: z.object({
    uz: z.string().min(1),
    ru: z.string().optional(),
    uzc: z.string().optional(),
  }),
  description: z.object({
    uz: z.string().min(1),
    ru: z.string().optional(),
    uzc: z.string().optional(),
  }),
  image: z.string().min(1),
  price: z.union([z.string().min(1), z.number().min(1)]),
  sort: z.number(),
});
