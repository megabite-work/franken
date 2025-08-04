import { z, ZodType } from "zod";
import { FormValues, ModeratorType } from "../types/moderator.types";

export const validationSchema: ZodType<FormValues> = z
  .object({
    type: z.enum([ModeratorType.ANNOUNCEMENT, ModeratorType.SERVICE]),
    types: z.array(z.string().min(1)),
    scopes: z.array(z.string().min(1)),
    full_name: z.string().min(1),
    login: z.string().min(1),
    password: z.string().min(1),
    password_confirmation: z.string().min(1),
    is_active: z.boolean(),
  })
  .refine((data) => data.password === data.password_confirmation, {
    message: "Passwords do not match",
    path: ["password_confirmation"],
  });
