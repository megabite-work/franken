import { z, ZodType } from "zod";
import { FormValues } from "../types/partner.types";

export const getValidationSchema = ({
  isEdit,
}: {
  isEdit: boolean;
}): ZodType<FormValues> => {
  return z
    .object({
      type: z.enum(["estate", "car"]),
      services: z.array(z.string()),
      full_name: z.string().min(1),
      login: z.string().min(1),
      password: isEdit ? z.string().optional() : z.string().min(1),
      password_confirmation: isEdit ? z.string().optional() : z.string().min(1),
      is_active: z.boolean(),
    })
    .refine(
      (data) =>
        data.password === data.password_confirmation ||
        (!data.password && !data.password_confirmation),
      {
        message: "Passwords do not match",
        path: ["password_confirmation"],
      }
    );
};
