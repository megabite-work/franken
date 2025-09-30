export type Option<T = string> = {
  value: T;
  label: string;
  icon?: React.ReactNode;
  children?: Option[];
};

export type Translation = {
  uz: string;
  ru: string;
  en: string;
};
