import React, { useState } from "react";
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import Button from "@/components/ui/button";
import { FilterIcon } from "@/components/Icons";
import { SelectField } from "@/components/ui/select";
import RangeDatePickerField from "@/components/RangeDatepickerField";
import { DateRange } from "react-day-picker";
import { format } from "date-fns";
import { getParamsFromUrl, redirectWithParams } from "@/apps/admin/utils/url";
import { Controller, useForm } from "react-hook-form";
import { AdditionalServiceType } from "@/apps/admin/features/additional-service/types/additional-service.types";
import { STATUS_TYPES } from "@/apps/admin/constants/options";

type FormValues = {
  date?: DateRange;
  status?: string;
  service_type?: string;
};

const FilterButton = () => {
  const [open, setOpen] = useState(false);

  const params = getParamsFromUrl(["status", "from", "to", "service_type"]);

  const defaultValues: FormValues = {
    ...params,
    date: {
      from: params.from ? new Date(params.from as string) : undefined,
      to: params.to ? new Date(params.to as string) : undefined,
    },
  };

  const { handleSubmit, control, watch } = useForm<FormValues>({
    defaultValues,
  });

  const onSubmit = (data: FormValues) => {
    const { date, ...rest } = data;
    const params = {
      ...rest,
      from: data.date?.from ? format(data.date.from, "yyyy-MM-dd") : undefined,
      to: data.date?.to ? format(data.date.to, "yyyy-MM-dd") : undefined,
    };

    redirectWithParams({ params });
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
      <DropdownMenuContent align="end" className="flex flex-col gap-2">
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
              <SelectField
                placeholder="Status"
                options={STATUS_TYPES}
                value={field.value}
                onValueChange={(value) => field.onChange(value)}
              />
            )}
          />
          <Controller
            name="service_type"
            control={control}
            render={({ field }) => (
              <SelectField
                placeholder="Xizmat turi"
                options={[
                  {
                    value: "sale",
                    label: "Sotuv",
                  },
                  {
                    value: "management",
                    label: "Boshqaruv",
                  },
                ]}
                value={field.value || undefined}
                onValueChange={field.onChange}
              />
            )}
          />
          <div className="flex gap-2 mt-4">
            <Button
              size="lg"
              type="button"
              variant="secondary"
              className="w-max"
              onClick={() => {
                handleOpenChange(false);
                window.location.href = window.location.pathname;
              }}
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
