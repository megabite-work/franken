import React, { useState } from "react";
import { DateRange } from "react-day-picker";
import { Controller, useForm } from "react-hook-form";
import { format } from "date-fns";
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import Button from "@/components/ui/button";
import { FilterIcon } from "@/components/Icons";
import { SelectField } from "@/components/ui/select";
import RangeDatePickerField from "@/apps/admin/components/RangeDatepickerField";
import { getParamsFromUrl, redirectWithParams } from "@/apps/admin/utils/url";
import { TariffType } from "../../tariff/types/tariff.types";
import { TransactionType } from "../types/transaction.types";

type FormValues = {
  date?: DateRange;
  type?: TransactionType;
  why?: TariffType;
};

type Props = {
  url: {
    redirect: string;
  };
};

const FilterButton = ({ url }: Props) => {
  const [open, setOpen] = useState(false);

  const params = getParamsFromUrl(["type", "why", "from", "to"]);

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
            name="type"
            render={({ field }) => (
              <SelectField
                placeholder="Tranzaksiya turi"
                options={[
                  {
                    label: "Kirim",
                    value: TransactionType.INPUT,
                  },
                  {
                    label: "Chiqim",
                    value: TransactionType.OUTPUT,
                  },
                ]}
                value={field.value}
                onValueChange={(value) => field.onChange(value)}
              />
            )}
          />
          {watch("type") === TransactionType.OUTPUT && (
            <Controller
              control={control}
              name="why"
              render={({ field }) => (
                <SelectField
                  placeholder="Manba"
                  options={[
                    {
                      label: "Oylik paketlar",
                      value: TariffType.BASE,
                    },
                    {
                      label: "Paketsiz",
                      value: TariffType.VIEW,
                    },
                    {
                      label: "E’lonni joylashtirish",
                      value: TariffType.POST,
                    },
                  ]}
                  value={field.value}
                  onValueChange={(value) => field.onChange(value)}
                />
              )}
            />
          )}
          <div className="flex gap-2 mt-4">
            <Button size="lg" variant="secondary" className="w-max" asChild>
              <a href={url.redirect}>Bekor qilish</a>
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
