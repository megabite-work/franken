import RangeDatePickerField from "@/apps/admin/components/RangeDatepickerField";
import { SelectField } from "@/components/ui/select";
import React from "react";

const PostFilter = () => {
  return (
    <div className="flex items-center justify-between">
      <div className="min-w-[174px]">
        <SelectField placeholder="Tanlang" options={TIME_OPTIONS} />
      </div>
      <h2 className="heading-2">E’lon joylashtirish bo’yicha</h2>
      <RangeDatePickerField
        popoverContentProps={{ align: "end" }}
        // date={field.value}
        // setDate={(date) => field.onChange(date)}
        placeholder="Davrni tanlash"
        buttonProps={{
          size: "lg",
          variant: "secondary",
          className: "text-primary flex-row-reverse",
        }}
      />
    </div>
  );
};

export default PostFilter;

const TIME_OPTIONS = [
  { label: "Bugun", value: "today" },
  { label: "Joriy xafta", value: "week" },
  { label: "Joriy oy", value: "month" },
  { label: "Joriy yil", value: "year" },
];
