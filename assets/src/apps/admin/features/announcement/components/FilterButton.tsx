import React, { useState } from "react";
import { DateRange } from "react-day-picker";
import { Controller, useForm } from "react-hook-form";
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import Button from "@/components/ui/button";
import { FilterIcon } from "@/components/Icons";
import { SelectField } from "@/components/ui/select";
import { MultiSelectField } from "@/apps/admin/components/MultiSelectField";
import {
  ANNOUNCEMENT_TYPES,
  PROPERTY_TYPES,
  REGIONS,
  STATUS_TYPES,
} from "@/apps/admin/constants/options";
import RangeDatePickerField from "@/apps/admin/components/RangeDatepickerField";

type FormValues = {
  date?: DateRange;
  status?: string[];
  type?: string;
  categoryIds?: string[];
  deal_type?: string;
  regions?: string[];
  districts?: string[];
};

const defaultValues: FormValues = {
  status: [],
  type: "",
  categoryIds: [],
  deal_type: "",
  regions: [],
  districts: [],
};

const FilterButton = () => {
  const [open, setOpen] = useState(false);

  const { handleSubmit, control, watch } = useForm<FormValues>({
    defaultValues,
  });

  const onSubmit = (data: FormValues) => {
    console.log(data);
  };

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
      <DropdownMenuContent align="end">
        <form onSubmit={handleSubmit(onSubmit)} className="flex flex-col gap-2">
          <Controller
            control={control}
            name="date"
            render={({ field }) => (
              <RangeDatePickerField
                popoverContentProps={{ align: "end" }}
                date={field.value}
                setDate={(date) => field.onChange(date)}
                placeholder="Dan - Gacha"
              />
            )}
          />
          <Controller
            control={control}
            name="status"
            render={({ field }) => (
              <MultiSelectField
                values={field.value ?? []}
                onChange={(value) => field.onChange(value)}
                options={STATUS_TYPES}
                placeholder="Status"
              />
            )}
          />
          <Controller
            control={control}
            name="type"
            render={({ field }) => (
              <SelectField
                placeholder="Mulk turi"
                options={PROPERTY_TYPES}
                value={field.value}
                onValueChange={(value) => field.onChange(value)}
              />
            )}
          />
          <Controller
            control={control}
            name="categoryIds"
            render={({ field }) => (
              <MultiSelectField
                values={field.value ?? []}
                onChange={(value) => field.onChange(value)}
                options={STATUS_TYPES}
                placeholder="Mulk kategoriyasi"
              />
            )}
          />
          <Controller
            control={control}
            name="deal_type"
            render={({ field }) => (
              <SelectField
                placeholder="E’lon turi"
                options={ANNOUNCEMENT_TYPES}
                value={field.value}
                onValueChange={(value) => field.onChange(value)}
              />
            )}
          />
          <Controller
            control={control}
            name="regions"
            render={({ field }) => (
              <SelectField
                placeholder="Hudud"
                options={REGIONS}
                value={field.value?.[0] ?? ""}
                onValueChange={(value) => field.onChange([value])}
              />
            )}
          />
          <Controller
            control={control}
            name="districts"
            render={({ field }) => (
              <SelectField
                placeholder="Tuman/Shaxar"
                options={REGIONS.find((region) => region.value === watch("regions")?.[0])?.children ?? []}
                searchable={true}
                value={field.value?.[0] ?? ""}
                onValueChange={(value) => field.onChange([value])}
              />
            )}
          />
          <div className="flex gap-2 mt-4">
            <Button
              size="lg"
              variant="secondary"
              className="w-max"
              onClick={() => handleOpenChange(false)}
            >
              Bekor qilish
            </Button>
            <Button type="submit" size="lg" className="w-max">
              Filterni qo'llash
            </Button>
          </div>
        </form>
      </DropdownMenuContent>
    </DropdownMenu>
  );
};

export default FilterButton;
