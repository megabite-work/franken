export type Bonus = {
  id: number;
  title: string;
  key: string;
  value: string;
};

export type BonusUpdatePayload = Array<{
  id: number;
  value: string;
}>;

export type FormValues = BonusUpdatePayload;
