import getIcon from "@/components/Icons";
import { Option } from "@/types";

export const STATUS_TYPES: Option[] = [
  {
    value: "active",
    label: "Aktiv",
    icon: getIcon({ name: "check", className: "size-6 text-success" }),
  },
  { value: "moderation_primary", label: "Moderatsiyada (Birlamchi)" },
  { value: "moderation_current", label: "Moderatsiyada (Joriy)" },
  { value: "moderation_retry", label: "Moderatsiyada (Qayta)" },
  {
    value: "moderation_primary_rejected",
    label: "Moderatsiyada (Birlamchi - Rad qilingan)",
  },
  {
    value: "moderation_retry_rejected",
    label: "Moderatsiyada (Qayta - Rad qilingan)",
  },
  { value: "inactive", label: "Noaktiv" },
  { value: "inactive_suspended", label: "Noaktiv (To’xtatilgan)" },
  { value: "deleted", label: "O’chirilgan" },
];

export const PROPERTY_TYPES: Option[] = [
  { value: "real_estate", label: "Ko’chmas mulk" },
  { value: "vehicle", label: "Transport vositasi" },
];

export const ANNOUNCEMENT_TYPES: Option[] = [
  { value: "sale", label: "Sotuv" },
  { value: "rent", label: "Ijara" },
];

export const AD_TYPES: Option[] = [
  { value: "real_estate_sale", label: "Ko’chmas mulk sotuvi" },
  { value: "vehicle_sale", label: "Transport sotuvi" },
  { value: "real_estate_rent", label: "Ko’chmas mulk ijarasi" },
  { value: "vehicle_rent", label: "Transport ijarasi" },
];

export const PROPERTY_CATEGORIES: Option[] = [
  { value: "multi_storey", label: "Ko’p qavatli turar joy" },
  { value: "individual", label: "Individual turar joy" },
  { value: "non_residential", label: "Noturar joy" },
  { value: "empty_land", label: "Bo’sh yer" },
  { value: "other", label: "Boshqa" },
];

export const REGIONS: Option[] = [
  { value: "tashkent_city", label: "Toshkent shahri" },
  { value: "andijan", label: "Andijon viloyati" },
  { value: "bukhara", label: "Buxoro viloyati" },
  { value: "fergana", label: "Farg’ona viloyati" },
  { value: "jizzakh", label: "Jizzax viloyati" },
  { value: "navoiy", label: "Navoiy viloyati" },
];

export const REAL_ESTATE_SERVICES: Option[] = [
  { label: "Avtoremont", value: "avtoremont" },
  { label: "Ximchistka", value: "ximchistka" },
  { label: "Tonirovka", value: "tonirovka" },
  { label: "Evakuator xizmati", value: "evakuator" },
  { label: "Avtomobilni yuvish", value: "car_wash" },
  { label: "Elektr xizmatlari", value: "electrical" },
  { label: "O’t o'chdirish xizmati", value: "fire_service" },
];

export const VEHICLE_SERVICES: Option[] = [
  { label: "Avtoremont", value: "avtoremont" },
  { label: "Ximchistka", value: "ximchistka" },
  { label: "Tonirovka", value: "tonirovka" },
  { label: "Evakuator xizmati", value: "evakuator" },
  { label: "Avtomobilni yuvish", value: "car_wash" },
  { label: "Elektr xizmatlari", value: "electrical" },
  { label: "O’t o'chdirish xizmati", value: "fire_service" },
];