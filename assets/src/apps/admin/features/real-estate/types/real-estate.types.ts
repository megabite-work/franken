import { PROPERTY_TYPES } from "@/apps/admin/constants/options";

export enum AttributeViewType {
  MAIN = "main",
  ADDITIONAL = "additional",
  LOCATION = "location",
  PRICE = "price",
}

export enum AttributeInputType {
  TEXT = "text",
  NUMBER = "number",
  RADIO = "radio",
  CHECKBOX = "checkbox",
}

export type AttributeCreateType = {
  category_id?: number | string;
  deal_type?: (typeof PROPERTY_TYPES)[number]["value"];
  title: {
    uz: string;
    ru?: string;
    uzc?: string;
  };
  type: AttributeInputType;
  position?: number;
  is_active?: boolean;
  view_type: AttributeViewType;
  attribute_values: {
    uz: string;
    ru?: string;
    uzc?: string;
  }[];
  has_other?: boolean;
};

export type AttributeUpdateType = Omit<AttributeCreateType, "attribute_values">;

export type AttributeType = {
  id: number;
  nameUz: string;
  values: string;
  hasOther: boolean;
  isMultipleSelect: boolean;
  position: number;
  type: AttributeInputType;
  isActive: boolean;
  viewType: AttributeViewType;
};
