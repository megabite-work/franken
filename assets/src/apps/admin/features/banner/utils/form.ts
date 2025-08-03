import z, { ZodType } from "zod";
import { FormValues } from "../types/banner.types";

export const validationSchema: ZodType<FormValues> = z.object({
  title: z.string().min(1),
  image: z.string().min(1),
  link: z.string().min(1).url(),
  sort: z.number().min(1),
  is_active: z.boolean(),
});
