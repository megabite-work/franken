export enum AttributeViewType {
  MAIN = "main",
  ADDITIONAL = "additional",
  LOCATION = "location",
  PRICE = "price",
}

export type AttributeCreateType = {
  category_id?: number | string;
  service_id?: number | string;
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
