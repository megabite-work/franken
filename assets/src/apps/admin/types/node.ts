import { Translation } from "@/types";

export type Node = {
  id: number;
  title: Translation;
  code?: string;
  is_active?: boolean;
  children?: Node[];
};

export type NullToOptional<T> = {
  [K in keyof T as null extends T[K] ? K : never]?: Exclude<T[K], null>;
} & {
  [K in keyof T as null extends T[K] ? never : K]: T[K];
};
