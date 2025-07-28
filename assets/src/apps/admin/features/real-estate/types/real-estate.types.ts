export enum AttributeViewType {
  MAIN = "main",
  ADDITIONAL = "additional",
  LOCATION = "location",
  PRICE = "price",
}

export type AttributeCreateType = {
  category_id?: number | string;
  deal_type?: string;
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

// export type AttributeType = {
//   id: number;
//   attribute: {
//     id: number;
//     title: {
//       ru: string;
//       uz: string;
//       uzc: string;
//     };
//     key: string;
//     type: string;
//     has_other: boolean;
//     has_comment: boolean;
//     is_multiple_select: boolean;
//     attribute_values: Array<{
//       id: number;
//       title: {
//         ru: string;
//         uz: string;
//         uzc: string;
//       };
//     }>;
//   };
//   deal_type: string;
//   position: number;
//   type: AttributeViewType;
//   is_active: boolean;
// };

export type AttributeType = {
  id: number;
  nameUz: string;
  values: string;
  hasOther: boolean;
  isMultipleSelect: boolean;
  position: number;
  type: string;
  isActive: boolean;
};
