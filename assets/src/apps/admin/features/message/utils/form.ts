import z, { ZodType } from "zod";
import { FormValues } from "../types/message.types";

export const validationSchema: ZodType<FormValues> = z.object({
  title: z.string().min(1),
  image: z.string().min(1),
  body: z.string().min(1),
  is_published: z.boolean(),
});
