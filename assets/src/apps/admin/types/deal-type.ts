export type DealType = {
  id: number;
  category: {
    id: number;
    title: {
      uz: string;
      ru?: string;
      uzc?: string;
    };
    type: string;
  };
  deal_type: string;
  is_active: boolean;
};
