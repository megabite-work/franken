import React, { useState } from "react";
import { DateRange } from "react-day-picker";
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import Button from "@/components/ui/button";
import { FilterIcon } from "@/components/Icons";
import { Label } from "@/components/ui/label";
import { SelectField } from "@/components/ui/select";
import PriceField from "@/components/PriceField";
import { Controller, useForm } from "react-hook-form";
import { Checkbox } from "@/components/ui/checkbox";
import { getParamsFromUrl, redirectWithParams } from "@/apps/admin/utils/url";
import RangeDatePickerField from "@/components/RangeDatepickerField";
import { format } from "date-fns";

type FormValues = {
  date?: DateRange;
  used_balance_from?: number;
  used_balance_to?: number;
  balance_from?: number;
  balance_to?: number;
  is_identified?: string;
  is_guest?: boolean;
  is_enabled_push_notification?: boolean;
};

type Props = {
  url: {
    redirect: string;
  };
};

const FilterButton = ({ url }: Props) => {
  const [open, setOpen] = useState<boolean>(false);

  const params = getParamsFromUrl([
    "dateFrom",
    "dateTo",
    "usedBalanceFrom",
    "usedBalanceTo",
    "balanceFrom",
    "balanceTo",
    "is_identified",
    "is_enabled_push_notification",
    "is_guest",
  ]);

  const defaultValues: FormValues = {
    date: {
      from: params.dateFrom ? new Date(params.dateFrom as string) : undefined,
      to: params.dateTo ? new Date(params.dateTo as string) : undefined,
    },
    used_balance_from: params.usedBalanceFrom
      ? Number(params.usedBalanceFrom)
      : undefined,
    used_balance_to: params.usedBalanceTo
      ? Number(params.usedBalanceTo)
      : undefined,
    balance_from: params.balanceFrom ? Number(params.balanceFrom) : undefined,
    balance_to: params.balanceTo ? Number(params.balanceTo) : undefined,
    is_identified: params.is_identified
      ? (params.is_identified as string)
      : undefined,
    is_guest: params.is_guest ? params.is_guest === "true" : undefined,
    is_enabled_push_notification: params.is_enabled_push_notification
      ? params.is_enabled_push_notification === "true"
      : undefined,
  };

  const handleOpenChange = (open: boolean) => {
    setOpen(open);
  };

  const { control, handleSubmit } = useForm<FormValues>({
    defaultValues,
  });

  const onSubmit = (data: FormValues) => {
    const { date, is_guest, is_enabled_push_notification, ...rest } = data;

    const params = {
      ...rest,
      is_guest: is_guest ? "true" : is_guest === false ? "false" : undefined,
      is_enabled_push_notification: is_enabled_push_notification
        ? "true"
        : is_enabled_push_notification === false
        ? "false"
        : undefined,
      from: data.date?.from ? format(data.date.from, "yyyy-MM-dd") : undefined,
      to: data.date?.to ? format(data.date.to, "yyyy-MM-dd") : undefined,
    };

    redirectWithParams({ params });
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
          </div>
          <div className="flex flex-col gap-2">
            <Label className="label-sm-regular font-semibold">
              Ishlatgan puli
            </Label>
            <div className="flex items-center gap-2">
              <Controller
                name="used_balance_from"
                control={control}
                render={({ field: { onChange, ...field } }) => (
                  <PriceField
                    label="Dan"
                    className="w-[150px]"
                    floatLabel
                    {...field}
                    onValueChange={(value) => onChange(value.floatValue)}
                  />
                )}
              />
              <Controller
                name="used_balance_to"
                control={control}
                render={({ field: { onChange, ...field } }) => (
                  <PriceField
                    label="Gacha"
                    className="w-[150px]"
                    floatLabel
                    {...field}
                    onValueChange={(value) => onChange(value.floatValue)}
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
                name="balance_from"
                control={control}
                render={({ field: { onChange, ...field } }) => (
                  <PriceField
                    label="Dan"
                    className="w-[150px]"
                    floatLabel
                    {...field}
                    onValueChange={(value) => onChange(value.floatValue)}
                  />
                )}
              />
              <Controller
                name="balance_to"
                control={control}
                render={({ field: { onChange, ...field } }) => (
                  <PriceField
                    label="Gacha"
                    className="w-[150px]"
                    floatLabel
                    {...field}
                    onValueChange={(value) => onChange(value.floatValue)}
                  />
                )}
              />
            </div>
          </div>
          <Controller
            name="is_identified"
            control={control}
            render={({ field }) => (
              <SelectField
                placeholder="Identifikatsiya holati"
                options={[
                  {
                    label: "Identifikatsiyadan o'tgan",
                    value: "true",
                  },
                  {
                    label: "Identifikatsiyadan o'tmagan",
                    value: "false",
                  },
                ]}
                value={field.value}
                onValueChange={(value) => field.onChange(value)}
              />
            )}
          />
          <div className="flex flex-col gap-2 mt-4">
            <Controller
              name="is_guest"
              control={control}
              render={({ field }) => (
                <div className="flex items-center gap-3">
                  <Checkbox
                    id="is_guest"
                    checked={field.value}
                    onCheckedChange={field.onChange}
                  />
                  <Label htmlFor="is_guest">Mehmon</Label>
                </div>
              )}
            />
            <Controller
              name="is_enabled_push_notification"
              control={control}
              render={({ field }) => (
                <div className="flex items-center gap-3">
                  <Checkbox
                    id="is_enabled_push_notification"
                    checked={field.value}
                    onCheckedChange={field.onChange}
                  />
                  <Label htmlFor="is_enabled_push_notification">
                    Push bildirishnomalar yoqillgan
                  </Label>
                </div>
              )}
            />
          </div>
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
