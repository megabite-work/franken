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
import RangeDatepickerField from "@/apps/admin/components/RangeDatepickerField";
import { Label } from "@/components/ui/label";
import { SelectField } from "@/components/ui/select";
import PriceField from "@/apps/admin/components/PriceField";
import { Controller, useForm } from "react-hook-form";
import { Checkbox } from "@/components/ui/checkbox";

type FormValues = {
  period: DateRange;
  currentBalance: {
    min?: number;
    max?: number;
  };
  spentBalance: {
    min?: number;
    max?: number;
  };
  identification?: number;
  guest: boolean;
  notification: boolean;
};

const defaultValues: FormValues = {
  period: {
    from: new Date(2025, 0, 20),
    to: addDays(new Date(2025, 0, 20), 20),
  },
  currentBalance: {
    min: undefined,
    max: undefined,
  },
  spentBalance: {
    min: undefined,
    max: undefined,
  },
  identification: undefined,
  guest: false,
  notification: false,
};
const FilterButton = () => {
  const [open, setOpen] = useState<boolean>(false);
  const [date, setDate] = useState<DateRange | undefined>({
    from: new Date(2025, 0, 20),
    to: addDays(new Date(2025, 0, 20), 20),
  });

  const handleOpenChange = (open: boolean) => {
    setOpen(open);
  };

  const { control, handleSubmit } = useForm<FormValues>({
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
            <RangeDatepickerField
              popoverContentProps={{ align: "end" }}
              date={date}
              setDate={setDate}
            />
          </div>
          <div className="flex flex-col gap-2">
            <Label className="label-sm-regular font-semibold">
              Ishlatgan puli
            </Label>
            <div className="flex items-center gap-2">
              <Controller
                name="spentBalance.min"
                control={control}
                render={({ field }) => (
                  <PriceField
                    label="Dan"
                    className="w-[150px]"
                    floatLabel
                    {...field}
                  />
                )}
              />
              <Controller
                name="spentBalance.max"
                control={control}
                render={({ field }) => (
                  <PriceField
                    label="Gacha"
                    className="w-[150px]"
                    floatLabel
                    {...field}
                  />
                )}
              />
            </div>
          </div>
          <div className="flex flex-col gap-2">
            <Label className="label-sm-regular font-semibold">
              Joriy balansi
            </Label>
            <div className="flex items-center gap-2">
              <Controller
                name="currentBalance.min"
                control={control}
                render={({ field }) => (
                  <PriceField
                    label="Dan"
                    className="w-[150px]"
                    floatLabel
                    {...field}
                  />
                )}
              />
              <Controller
                name="currentBalance.max"
                control={control}
                render={({ field }) => (
                  <PriceField
                    label="Gacha"
                    className="w-[150px]"
                    floatLabel
                    {...field}
                  />
                )}
              />
            </div>
          </div>
          <Controller
            name="identification"
            control={control}
            render={({ field }) => (
              <SelectField
                options={[
                  {
                    label: "Identifikatsiyadan o'tgan",
                    value: "passed",
                  },
                  {
                    label: "Identifikatsiyadan o'tmagan",
                    value: "not-passed",
                  },
                ]}
                placeholder="Identifikatsiya holati"
                onValueChange={field.onChange}
              />
            )}
          />
          <div className="flex flex-col gap-2 mt-4">
            <Controller
              name="guest"
              control={control}
              render={({ field }) => (
                <div className="flex items-center gap-3">
                  <Checkbox
                    id="guest"
                    checked={field.value}
                    onCheckedChange={field.onChange}
                  />
                  <Label htmlFor="guest">Mehmon</Label>
                </div>
              )}
            />
            <Controller
              name="notification"
              control={control}
              render={({ field }) => (
                <div className="flex items-center gap-3">
                  <Checkbox
                    id="notification"
                    checked={field.value}
                    onCheckedChange={field.onChange}
                  />
                  <Label htmlFor="notification">
                    Push bildirishnomalar yoqillgan
                  </Label>
                </div>
              )}
            />
          </div>
          <div className="flex gap-2 mt-4">
            <Button
              size="lg"
              variant="secondary"
              className="w-max"
              onClick={() => handleOpenChange(false)}
            >
              Bekor qilish
            </Button>
            <Button size="lg" className="w-max">
              Filterni qo'llash
            </Button>
          </div>
        </form>
      </DropdownMenuContent>
    </DropdownMenu>
  );
};

export default FilterButton;
