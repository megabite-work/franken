export type Message = {
  id: number;
  title: string;
  image: string;
  body: string;
  is_published: boolean;
  device_count: number;
  click_count: number;
  percentage: string;
  created_at: string;
};

export type MessageCreateType = {
  title: string;
  image: string;
  body: string;
  is_published: boolean;
};

export type FormValues = MessageCreateType & {};
