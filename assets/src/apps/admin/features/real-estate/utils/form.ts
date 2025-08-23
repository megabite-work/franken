import { z, ZodType } from "zod";
import {
  AttributeInputType,
  AttributeType,
  AttributeViewType,
} from "../types/real-estate.types";
import { FormValues } from "../components/Form";

export const validationSchema: ZodType<FormValues> = z.object({
  view_type: z.nativeEnum(AttributeViewType),
  title: z.object({
    uz: z.string().min(1),
    ru: z.string().optional(),
    uzc: z.string().optional(),
  }),
  parameter: z.string().optional(),
  attribute_values: z
    .array(
      z.object({
        uz: z.string().min(1),
        ru: z.string().optional(),
        uzc: z.string().optional(),
      })
    )
    .min(1),
  has_other: z.boolean().optional(),
  category_id: z.string().min(1),
  deal_type: z.string().optional(),
  type: z.nativeEnum(AttributeInputType),
  position: z.number().optional(),
  is_active: z.boolean().optional(),
});

export const getDefaultValues = ({
  view_type,
  category_id,
  deal_type,
  attribute,
}: {
  view_type?: AttributeViewType;
  category_id?: string;
  deal_type: string;
  attribute?: AttributeType;
}): FormValues => {
  if (attribute) {
    return {
      view_type: attribute?.viewType ?? view_type ?? AttributeViewType.MAIN,
      title: {
        uz: attribute?.nameUz,
        ru: attribute?.nameUz,
        uzc: attribute?.nameUz,
      },
      attribute_values: attribute?.values.split(",").map((item) => ({
        uz: item,
        ru: item,
        uzc: item,
      })),
      category_id: category_id,
      deal_type: deal_type,
      parameter: "",
      type: attribute.type,
      position: attribute?.position,
      is_active: attribute?.isActive ?? true,
      has_other: attribute?.hasOther,
    };
  }

  return {
    view_type: view_type ?? AttributeViewType.MAIN,
    title: {
      uz: "",
      ru: "",
      uzc: "",
    },
    attribute_values: [],
    category_id: category_id,
    deal_type: deal_type,
    parameter: "",
    type: AttributeInputType.CHECKBOX,
    position: 0,
    is_active: true,
    has_other: false,
  };
};
