import { z, ZodType } from "zod";
import { FormValues } from "../types/bonus.types";

export const validationSchema: ZodType<FormValues> = z.object({
  items: z.array(
    z.object({
      id: z.number(),
      title: z.string(),
      key: z.string(),
      value: z.string().min(1),
    })
  ),
});
