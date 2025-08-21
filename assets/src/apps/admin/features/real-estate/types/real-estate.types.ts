import { PROPERTY_TYPES } from "@/apps/admin/constants/options";

export enum AttributeViewType {
  MAIN = "main",
  ADDITIONAL = "additional",
  LOCATION = "location",
  PRICE = "price",
}

export type AttributeCreateType = {
  category_id?: number | string;
  deal_type?: (typeof PROPERTY_TYPES)[number]["value"];
  title: {
    uz: string;
    ru?: string;
    uzc?: string;
  };
  type?: string;
  position?: number;
  is_active?: boolean;
  view_type: AttributeViewType;
  attribute_values: {
    uz: string;
    ru?: string;
    uzc?: string;
  }[];
  has_other?: boolean;
  has_comment?: boolean;
  is_multiple_select?: boolean;
};

export type AttributeUpdateType = Omit<AttributeCreateType, "attribute_values">;

export type AttributeType = {
  id: number;
  nameUz: string;
  values: string;
  hasOther: boolean;
  isMultipleSelect: boolean;
  position: number;
  type: string;
  isActive: boolean;
  viewType: AttributeViewType;
};
