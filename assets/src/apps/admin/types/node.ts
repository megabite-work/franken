export type Node = {
  id: number;
  title: {
    ru: string;
    uz: string;
    uzc: string;
  };
  code?: string;
  is_active?: boolean;
};

export type NullToOptional<T> = {
  [K in keyof T as null extends T[K] ? K : never]?: Exclude<T[K], null>;
} & {
  [K in keyof T as null extends T[K] ? never : K]: T[K];
};
