import { MultiSelectField } from "@/apps/admin/components/MultiSelectField";
import {
  ANNOUNCEMENT_TYPES,
  PROPERTY_CATEGORIES,
} from "@/apps/admin/constants/options";
import { SelectField } from "@/components/ui/select";
import React from "react";

const FilterButton = () => {
  return (
    <div className="flex gap-4">
      <div className="w-[320px]">
        <MultiSelectField
          values={[]}
          onChange={() => {}}
          placeholder="Mulk kategoriyasi"
          options={PROPERTY_CATEGORIES}
        />
      </div>
      <div className="w-[240px]">
        <SelectField placeholder="E’lon turi" options={ANNOUNCEMENT_TYPES} />
      </div>
    </div>
  );
};

export default FilterButton;
