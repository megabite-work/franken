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
  types: {
    service: string;
  };
  type: ModeratorType;
  scopes: {
    estate_service: string;
  };
  scopesName: string;
  acceptedCount: number;
  rejectedCount: number;
  count: number;
  avgModerationTime: number;
};

export type ModeratorCreateType = {
  full_name: string;
  login: string;
  types: string[];
  scopes: string[];
  password?: string;
  password_confirmation?: string;
  is_active: boolean;
};

export type FormValues = ModeratorCreateType & {
  type: ModeratorType;
};
