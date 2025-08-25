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

export type AttributeUpdatePayload = {
  type: AttributeInputType;
  values: string[];
  has_other_field: boolean;
  is_active: boolean;
};

export type Attribute = {
  id: number;
  nameUz: string;
  values: string[];
  viewType: AttributeViewType;
  viewTypeName: string;
  position: number;
  type: AttributeInputType;
  hasOtherField: boolean;
  isActive: boolean;
};
