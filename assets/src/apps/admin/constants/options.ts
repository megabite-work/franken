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
  { value: "estate", label: "Ko’chmas mulk" },
  { value: "car", label: "Transport vositasi" },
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
  {
    value: "tashkent_city",
    label: "Toshkent shahri",
    children: [
      { value: "tashkent_city_district_1", label: "Toshkent shahri, 1-chorak" },
      { value: "tashkent_city_district_2", label: "Toshkent shahri, 2-chorak" },
      { value: "tashkent_city_district_3", label: "Toshkent shahri, 3-chorak" },
      { value: "tashkent_city_district_4", label: "Toshkent shahri, 4-chorak" },
      { value: "tashkent_city_district_5", label: "Toshkent shahri, 5-chorak" },
    ],
  },
  {
    value: "andijan",
    label: "Andijon viloyati",
    children: [
      { value: "andijan_district_1", label: "Andijon viloyati, 1-chorak" },
      { value: "andijan_district_2", label: "Andijon viloyati, 2-chorak" },
      { value: "andijan_district_3", label: "Andijon viloyati, 3-chorak" },
      { value: "andijan_district_4", label: "Andijon viloyati, 4-chorak" },
      { value: "andijan_district_5", label: "Andijon viloyati, 5-chorak" },
    ],
  },
  {
    value: "bukhara",
    label: "Buxoro viloyati",
    children: [
      { value: "bukhara_district_1", label: "Buxoro viloyati, 1-chorak" },
      { value: "bukhara_district_2", label: "Buxoro viloyati, 2-chorak" },
      { value: "bukhara_district_3", label: "Buxoro viloyati, 3-chorak" },
      { value: "bukhara_district_4", label: "Buxoro viloyati, 4-chorak" },
      { value: "bukhara_district_5", label: "Buxoro viloyati, 5-chorak" },
    ],
  },
  {
    value: "fergana",
    label: "Farg’ona viloyati",
    children: [
      { value: "fergana_district_1", label: "Farg’ona viloyati, 1-chorak" },
      { value: "fergana_district_2", label: "Farg’ona viloyati, 2-chorak" },
    ],
  },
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
