import { z, ZodType } from "zod";
import { AttributeType, AttributeViewType } from "../types/real-estate.types";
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
  has_comment: z.boolean().optional(),
  is_multiple_select: z.boolean().optional(),
  category_id: z.string().min(1),
  deal_type: z.string().optional(),
  type: z.string().optional(),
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
  deal_type?: string;
  attribute?: AttributeType;
}): FormValues => {
  if (attribute) {
    // return {
    //   view_type: attribute?.type,
    //   title: attribute?.attribute.title,
    //   attribute_values: attribute?.attribute.attribute_values.map((item) => ({
    //     uz: item.title.uz,
    //     ru: item.title.ru,
    //     uzc: item.title.uzc,
    //   })),
    //   category_id,
    //   deal_type: attribute?.deal_type,
    //   parameter: "",
    //   type: attribute?.attribute.type,
    //   is_multiple_select: attribute?.attribute.is_multiple_select,
    //   position: attribute?.position,
    //   is_active: attribute?.is_active,
    //   has_other: attribute?.attribute.has_other,
    //   has_comment: attribute?.attribute.has_comment,
    // };

    return {
      view_type: view_type ?? AttributeViewType.MAIN,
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
      category_id,
      deal_type: deal_type,
      parameter: "",
      type: attribute?.type,
      is_multiple_select: attribute?.isMultipleSelect,
      position: attribute?.position,
      is_active: attribute?.isActive,
      has_other: attribute?.hasOther,
      has_comment: false,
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
    category_id,
    deal_type: deal_type,
    parameter: "",
    type: "text",
    is_multiple_select: false,
    position: 0,
    is_active: true,
    has_other: false,
    has_comment: false,
  };
};
