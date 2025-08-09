export type Message = {
  id: number;
  title: string;
  image: string;
  body: string;
  isPublished: boolean;
  deviceCount: number;
  clickCount: number;
  percentage: string;
  createdAt: string;
};

export type MessageCreateType = {
  title: string;
  image: string;
  body: string;
  is_published: boolean;
};

export type FormValues = MessageCreateType & {};
