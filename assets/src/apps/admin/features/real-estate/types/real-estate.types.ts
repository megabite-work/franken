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

export type AttributeValue = {
  title: string;
  is_active: boolean;
};

export type AttributeUpdatePayload = {
  type: AttributeInputType;
  values: Array<AttributeValue>;
  has_other_field: boolean;
  is_active: boolean;
};

export type Attribute = {
  id: number;
  nameUz: string;
  values: Array<AttributeValue>;
  viewType: AttributeViewType;
  viewTypeName: string;
  position: number;
  type: AttributeInputType;
  hasOtherField: boolean;
  isActive: boolean;
};
