import React from "react";
import { Controller, useForm } from "react-hook-form";

import { zodResolver } from "@hookform/resolvers/zod";
import DatepickerField from "@/apps/admin/components/DatepickerField";
import PriceField from "@/apps/admin/components/PriceField";
import DiscountField from "@/apps/admin/components/DiscountField";
import { cn } from "@/lib/utils";
import { SelectField } from "@/components/ui/select";
import { BILLING_CYCLE_TYPES } from "@/apps/admin/constants/options";
import {
  FormValues,
  Tariff,
  TariffCreateType,
  TariffType,
} from "../types/tariff.types";
import { format } from "date-fns";
import apiClient from "@/utils/api";
import Input from "@/components/ui/input";
import NumericField from "@/apps/admin/components/NumericField";
import { validationSchema } from "../utils/form";

type Props = {
  footer: React.ReactNode;
  className?: string;
  defaultValues?: Partial<Tariff>;
  submitUrl: string;
  setIsLoading: (isLoading: boolean) => void;
};

const Form = ({
  footer,
  className,
  defaultValues,
  submitUrl,
  setIsLoading,
}: Props) => {
  const form = useForm<FormValues>({
    defaultValues: {
      billing_cycle: defaultValues?.billing_cycle,
      type: defaultValues?.type,
      price: defaultValues?.price,
      sale: defaultValues?.sale,
      expires_at: defaultValues?.expires_at,
      is_active: defaultValues?.is_active ?? true,
      title: defaultValues?.title?.uz,
    },
    resolver: zodResolver(validationSchema),
  });

  const {
    handleSubmit,
    control,
    formState: { errors },
  } = form;

  const onSubmit = (data: FormValues) => {
    const body: TariffCreateType = {
      ...data,
      title: data.title ?? "",
      limit: data.limit ?? 0,
      price: data.price ?? 0,
      sale: data.sale ?? 0,
      billing_cycle: data.billing_cycle,
      type: data.type ?? TariffType.BASE,
      is_active: data.is_active ?? false,
      expires_at: data.expires_at
        ? format(Number(data.expires_at), "dd.MM.yyyy")
        : "",
    };

    setIsLoading(true);

    apiClient({
      method: Boolean(defaultValues?.id) ? "PUT" : "POST",
      url: submitUrl,
      data: body,
    })
      .then((response) => {
        console.log({ response });
      })
      .catch(() => {})
      .finally(() => {
        setIsLoading(false);
      });
  };

  return (
    <form
      onSubmit={handleSubmit(onSubmit)}
      className={cn("flex flex-col gap-6", className)}
    >
      {form.watch("type") === TariffType.BASE && (
        <Controller
          name="title"
          control={control}
          render={({ field }) => (
            <Input placeholder="Nomi" {...field} error={!!errors.title} />
          )}
        />
      )}
      {form.watch("type") === TariffType.BASE && (
        <Controller
          name="limit"
          control={control}
          render={({ field }) => (
            <NumericField
              {...field}
              onChange={() => {}}
              label="Oylik limit"
              floatLabel
              onValueChange={({ floatValue }) =>
                field.onChange(Number(floatValue))
              }
              decimalScale={0}
              allowNegative={false}
              error={!!errors.limit}
            />
          )}
        />
      )}
      {(form.watch("type") === TariffType.POST ||
        form.watch("type") === TariffType.TOP) && (
        <Controller
          name="billing_cycle"
          control={control}
          render={({ field }) => (
            <SelectField
              placeholder="Davomiylik"
              options={BILLING_CYCLE_TYPES}
              value={field.value}
              onValueChange={field.onChange}
              error={!!errors.billing_cycle}
            />
          )}
        />
      )}
      <Controller
        name="price"
        control={control}
        render={({ field }) => (
          <PriceField
            {...field}
            onChange={() => {}}
            label={
              form.watch("type") === TariffType.VIEW
                ? "1 ta e’lon uchun narx"
                : "Narxi"
            }
            floatLabel
            onValueChange={({ floatValue }) =>
              field.onChange(Number(floatValue))
            }
            error={!!errors.price}
          />
        )}
      />
      <Controller
        name="sale"
        control={control}
        render={({ field }) => (
          <DiscountField
            {...field}
            onChange={() => {}}
            label="Chegirma"
            floatLabel
            onValueChange={({ floatValue }) =>
              field.onChange(Number(floatValue))
            }
            error={!!errors.sale}
          />
        )}
      />
      {(form.watch("type") === TariffType.BASE ||
        form.watch("type") === TariffType.POST ||
        form.watch("type") === TariffType.TOP) && (
        <Controller
          name="expires_at"
          control={control}
          render={({ field }) => (
            <DatepickerField
              {...field}
              label="Muddati"
              floatLabel
              date={field.value ? new Date(field.value) : undefined}
              setDate={(date) => {
                field.onChange(date ? date.getTime().toString() : undefined);
              }}
              error={!!errors.expires_at}
            />
          )}
        />
      )}
      {footer}
    </form>
  );
};

export default Form;
