import React, { useState } from "react";
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import Button from "@/components/ui/button";
import { FilterIcon } from "@/components/Icons";
import { SelectField } from "@/components/ui/select";
import { PROPERTY_TYPES, SERVICE_TYPES } from "@/apps/admin/constants/options";
import RangeDatePickerField from "@/apps/admin/components/RangeDatepickerField";
import { DateRange } from "react-day-picker";
import { format } from "date-fns";
import { getParamsFromUrl, redirectWithParams } from "@/apps/admin/utils/url";
import { Controller, useForm } from "react-hook-form";

type FormValues = {
  date?: DateRange;
  is_active?: string;
  type?: string;
  announcement_type?: string;
};

const ServiceFilterButton = () => {
  const [open, setOpen] = useState(false);

  const params = getParamsFromUrl([
    "is_active",
    "from",
    "to",
    "type",
    "announcement_type",
  ]);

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
            name="is_active"
            render={({ field }) => (
              <SelectField
                placeholder="Status"
                options={[
                  {
                    label: "Aktiv",
                    value: "true",
                  },
                  {
                    label: "Nofaol",
                    value: "false",
                  },
                ]}
                value={field.value}
                onValueChange={(value) => field.onChange(value)}
              />
            )}
          />
          <Controller
            name="type"
            control={control}
            render={({ field }) => (
              <SelectField
                placeholder="Xizmat turi"
                options={SERVICE_TYPES}
                value={field.value || undefined}
                onValueChange={field.onChange}
              />
            )}
          />
          <Controller
            name="announcement_type"
            control={control}
            render={({ field }) => (
              <SelectField
                placeholder="Mulk turi"
                options={PROPERTY_TYPES}
                value={field.value}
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

export default ServiceFilterButton;
