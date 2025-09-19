import { z, ZodType } from "zod";
import { AttributeInputType, Attribute } from "../types/real-estate.types";
import { FormValues } from "../components/Form";

export const validationSchema: ZodType<FormValues> = z.object({
  parameter: z.string().optional(),
  type: z.nativeEnum(AttributeInputType),
  values: z
    .array(
      z.object({
        title: z.string(),
        is_active: z.boolean(),
      })
    )
    .min(1),
  has_other_field: z.boolean(),
  is_active: z.boolean(),
});

export const getDefaultValues = ({
  attribute,
}: {
  attribute?: Attribute;
}): FormValues => {
  if (attribute) {
    return {
      values: attribute?.values.map((item) => ({
        title: item.title,
        is_active: item.is_active,
      })),
      type: attribute.type,
      has_other_field: attribute?.hasOtherField ?? false,
      is_active: attribute?.isActive ?? false,
    };
  }

  return {
    values: [],
    type: AttributeInputType.CHECKBOX,
    has_other_field: false,
    is_active: true,
  };
};

export const isHiddenOtherField = (attribute?: Attribute) => {
  if (!attribute) return false;

  const hiddenIds: number[] = [1, 3, 5];

  return hiddenIds.includes(attribute.id);
};
