import { z, ZodType } from "zod";
import { FormValues, ModeratorType } from "../types/moderator.types";

export const getValidationSchema = ({
  isEdit = false,
}: {
  isEdit?: boolean;
} = {}): ZodType<FormValues> => {
  return z
    .object({
      types: z.array(
        z.enum([ModeratorType.ANNOUNCEMENT, ModeratorType.SERVICE])
      ),
      scopes: z.array(z.string().min(1)),
      full_name: z.string().min(1),
      login: z.string().min(1),
      password: isEdit ? z.string().optional() : z.string().min(1),
      password_confirmation: isEdit ? z.string().optional() : z.string().min(1),
      is_active: z.boolean(),
    })
    .refine(
      (data) =>
        data.password === data.password_confirmation ||
        (isEdit && !data.password && !data.password_confirmation),
      {
        message: "Passwords do not match",
        path: ["password_confirmation"],
      }
    );
};
