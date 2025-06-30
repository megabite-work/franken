import React, { useState } from "react";
import { DateRange } from "react-day-picker";
import { addDays } from "date-fns";
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import Button from "@/components/ui/button";
import { FilterIcon } from "@/components/Icons";
import { DatePickerWithRange } from "@/apps/admin/components/RangeDatepickerField";
import { Label } from "@/components/ui/label";
import { SelectField } from "@/components/ui/select";
import { Controller, useForm } from "react-hook-form";

type FormValues = {
  period: DateRange;
  type: "income" | "outcome" | null;
  base: string | null;
};

const defaultValues: FormValues = {
  period: {
    from: new Date(2025, 0, 20),
    to: addDays(new Date(2025, 0, 20), 20),
  },
  base: null,
  type: null,
};

const FilterButton = () => {
  const [open, setOpen] = useState<boolean>(false);

  const handleOpenChange = (open: boolean) => {
    setOpen(open);
  };

  const { control, handleSubmit, watch } = useForm<FormValues>({
    defaultValues,
  });

  const onSubmit = (data: FormValues) => {
    console.log(data);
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
        <form className="flex flex-col gap-2" onSubmit={handleSubmit(onSubmit)}>
          <div className="flex flex-col gap-2">
            <Label className="label-sm-regular font-semibold">Davr</Label>
            <Controller
              name="period"
              control={control}
              render={({ field }) => (
                <DatePickerWithRange
                  popoverContentProps={{ align: "end" }}
                  date={field.value}
                  setDate={(val) => {
                    if (val) {
                      field.onChange(val);
                    }
                  }}
                />
              )}
            />
          </div>
          <Controller
            name="type"
            control={control}
            render={({ field }) => (
              <SelectField
                options={[
                  {
                    label: "Kirim",
                    value: "income",
                  },
                  {
                    label: "Chiqim",
                    value: "outcome",
                  },
                ]}
                placeholder="Tranzaksiya turi"
                onValueChange={field.onChange}
              />
            )}
          />
          {watch("type") === "outcome" && (
            <Controller
              name="base"
              control={control}
              render={({ field }) => (
                <SelectField
                  options={[
                    {
                      label: "E’lonni ko’rish",
                      value: "1",
                    },
                    {
                      label: "E’lonni joylashtirish",
                      value: "2",
                    },
                    {
                      label: "Paket sotib olish",
                      value: "3",
                    },
                  ]}
                  placeholder="Manba"
                  onValueChange={field.onChange}
                />
              )}
            />
          )}
          <div className="flex gap-2 mt-4">
            <Button
              size="lg"
              variant="secondary"
              className="w-max"
              type="button"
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
