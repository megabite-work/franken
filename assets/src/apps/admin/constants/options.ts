import getIcon from "@/components/Icons";
import { Option } from "@/types";
import { Status } from "@/types/status";

export const STATUS_TYPES: Option<Status>[] = [
  { value: Status.STATUS_CREATED, label: "Yaratildi" },
  { value: Status.STATUS_SENT_TO_MODERATION, label: "Moderatsiyada" },
  { value: Status.STATUS_PENDING, label: "Jarayonda" },
  { value: Status.STATUS_ACCEPTED, label: "Qabul qilingan" },
  { value: Status.STATUS_REJECTED, label: "Rad qilingan" },
  {
    value: Status.STATUS_ACTIVE,
    label: "Aktiv",
    icon: getIcon({ name: "check", className: "size-6 text-success" }),
  },
  { value: Status.STATUS_NOT_ACTIVE, label: "Noaktiv" },
  { value: Status.STATUS_DELETED, label: "O’chirilgan" },
  { value: Status.STATUS_EXPIRED, label: "Muddati tugagan" },
] as const;

export const PROPERTY_TYPES: Option[] = [
  { value: "estate", label: "Ko’chmas mulk" },
  { value: "car", label: "Transport vositasi" },
] as const;

export const SERVICE_TYPES: Option[] = [
  { value: "sale", label: "Sotuv" },
  { value: "rent", label: "Ijara" },
  { value: "management", label: "Boshqaruv" },
] as const;

export const ANNOUNCEMENT_TYPES: Option[] = [
  { value: "estate_sale", label: "Ko’chmas mulk sotuvi" },
  { value: "car_sale", label: "Transport sotuvi" },
  { value: "estate_rent", label: "Ko’chmas mulk ijarasi" },
  { value: "car_rent", label: "Transport ijarasi" },
  { value: "estate_service", label: "Ko’chmas mulk xizmatlari" },
  { value: "car_service", label: "Transport xizmatlari" },
] as const;

export const PROPERTY_CATEGORIES: Option[] = [
  { value: "multi_storey", label: "Ko’p qavatli turar joy" },
  { value: "individual", label: "Individual turar joy" },
  { value: "non_residential", label: "Noturar joy" },
  { value: "empty_land", label: "Bo’sh yer" },
  { value: "other", label: "Boshqa" },
] as const;

export const REAL_ESTATE_SERVICES: Option[] = [
  { label: "Avtoremont", value: "avtoremont" },
  { label: "Ximchistka", value: "ximchistka" },
  { label: "Tonirovka", value: "tonirovka" },
  { label: "Evakuator xizmati", value: "evakuator" },
  { label: "Avtomobilni yuvish", value: "car_wash" },
  { label: "Elektr xizmatlari", value: "electrical" },
  { label: "O’t o'chdirish xizmati", value: "fire_service" },
] as const;

export const VEHICLE_SERVICES: Option[] = [
  { label: "Avtoremont", value: "avtoremont" },
  { label: "Ximchistka", value: "ximchistka" },
  { label: "Tonirovka", value: "tonirovka" },
  { label: "Evakuator xizmati", value: "evakuator" },
  { label: "Avtomobilni yuvish", value: "car_wash" },
  { label: "Elektr xizmatlari", value: "electrical" },
  { label: "O’t o'chdirish xizmati", value: "fire_service" },
];

export const BILLING_CYCLE_TYPES: Option[] = [
  { label: "Oylik", value: "monthly" },
  { label: "Yillik", value: "year" },
  { label: "Kunlik", value: "day" },
] as const;
