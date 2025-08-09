import getIcon from "@/components/Icons";
import { Option } from "@/types";

export const STATUS_TYPES: Option[] = [
  { value: "created", label: "Created" },
  { value: "sent_to_moderation", label: "Sent to moderation" },
  { value: "accepted", label: "Accepted" },
  { value: "rejected", label: "Rejected" },
  {
    value: "active",
    label: "Aktiv",
    icon: getIcon({ name: "check", className: "size-6 text-success" }),
  },
  { value: "not_active", label: "Noaktiv" },
  { value: "deleted", label: "Deleted" },
  { value: "expired", label: "Expired" },
];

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

export const BILLING_CYCLE_TYPES: Option[] = [
  { label: "Oylik", value: "monthly" },
  { label: "Yillik", value: "year" },
  { label: "Kunlik", value: "day" },
] as const;
