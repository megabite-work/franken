export enum ModeratorType {
  ANNOUNCEMENT = "announcement",
  SERVICE = "service",
}

export type Moderator = {
  id: number;
  login: string;
  fullName: string;
  lang: string;
  role: string;
  isActive: boolean;
  types: Record<string, string>;
  type: ModeratorType;
  scopes: Record<string, string>;
  scopesName: string;
  acceptedCount: number;
  rejectedCount: number;
  count: number;
  avgModerationTime: number;
};

export type ModeratorCreateType = {
  full_name: string;
  login: string;
  types: ModeratorType[];
  scopes: string[];
  password?: string;
  password_confirmation?: string;
  is_active: boolean;
};

export type ModeratorUpdateType = Omit<
  ModeratorCreateType,
  "password" | "password_confirmation"
> & {
  id: number;
};

export type FormValues = ModeratorCreateType;
