import React, { useState } from "react";
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import Button from "@/components/ui/button";
import { FilterIcon } from "@/components/Icons";
import { SelectField } from "@/components/ui/select";
import { MultiSelectField } from "@/apps/admin/components/MultiSelectField";
import { ANNOUNCEMENT_TYPES, PROPERTY_CATEGORIES, PROPERTY_TYPES, REGIONS, STATUS_TYPES } from "@/apps/admin/constants/options";

const FilterButton = () => {
  const [open, setOpen] = useState(false);

  const handleOpenChange = (open: boolean) => {
    setOpen(open);
  };

  return (
    <DropdownMenu open={open} onOpenChange={handleOpenChange}>
      <DropdownMenuTrigger asChild>
        <Button size="lg" variant="secondary">
          Filter
          <FilterIcon className="size-6 text-primary" />
        </Button>
      </DropdownMenuTrigger>
      <DropdownMenuContent align="end" className="flex flex-col gap-2">
        <MultiSelectField values={[]} onChange={() => {}} options={STATUS_TYPES} placeholder="Status" />
        <SelectField placeholder="Mulk turi" options={PROPERTY_TYPES} />
        <SelectField placeholder="Mulk kategoriyasi" options={PROPERTY_CATEGORIES} />
        <SelectField placeholder="E’lon turi" options={ANNOUNCEMENT_TYPES} />
        <SelectField placeholder="Hudud" options={REGIONS} />
        <SelectField placeholder="Tuman/Shaxar" options={REGIONS} searchable={true} />
        <div className="flex gap-2 mt-4">
          <Button size="lg" variant="secondary" className="w-max" onClick={() => handleOpenChange(false)}>
            Bekor qilish
          </Button>
          <Button size="lg" className="w-max">
            Filterni qo'llash
          </Button>
        </div>
      </DropdownMenuContent>
    </DropdownMenu>
  );
};

export default FilterButton;
