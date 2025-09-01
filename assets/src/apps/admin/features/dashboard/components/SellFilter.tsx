import React from "react";
import { SelectField } from "@/components/ui/select";

const SellFilter = () => {
  return (
    <div className="flex items-center justify-between">
      <div className="min-w-[174px]">
        <SelectField placeholder="Tanlang" options={TIME_OPTIONS} />
      </div>
      <h2 className="heading-2">E’lonlar sotib olish bo’yicha</h2>
      <div className="w-[182px]"></div>
    </div>
  );
};

export default SellFilter;

const TIME_OPTIONS = [
  { label: "Bugun", value: "today" },
  { label: "Joriy xafta", value: "week" },
  { label: "Joriy oy", value: "month" },
  { label: "Joriy yil", value: "year" },
];
