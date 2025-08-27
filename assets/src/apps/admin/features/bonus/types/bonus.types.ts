export type Bonus = {
  id: number;
  title: string;
  key: string;
  value: string;
};

export type BonusesUpdatePayload = Array<{
  id: number;
  value: string;
}>;

export type FormValues = {
  items: Bonus[];
};
