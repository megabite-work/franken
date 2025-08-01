import React from "react";
import { Controller, useForm } from "react-hook-form";

import { zodResolver } from "@hookform/resolvers/zod";
import DatepickerField from "@/apps/admin/components/DatepickerField";
import PriceField from "@/apps/admin/components/PriceField";
import DiscountField from "@/apps/admin/components/DiscountField";
import { cn } from "@/lib/utils";
import {
  FormValues,
  Tariff,
  TariffCreateType,
  TariffType,
} from "../types/tariff.types";
import { format, parse } from "date-fns";
import apiClient from "@/utils/api";
import Input from "@/components/ui/input";
import NumericField from "@/apps/admin/components/NumericField";
import { validationSchema } from "../utils/form";

type Props = {
  footer: React.ReactNode;
  className?: string;
  defaultValues?: Partial<Tariff>;
  url: {
    submit: string;
    redirect: string;
  };
  setIsLoading: (isLoading: boolean) => void;
};

const Form = ({
  footer,
  className,
  defaultValues,
  url,
  setIsLoading,
}: Props) => {
  const form = useForm<FormValues>({
    defaultValues: {
      billing_cycle: defaultValues?.billingCycle ?? undefined,
      type: defaultValues?.type ?? undefined,
      price: defaultValues?.price ?? undefined,
      sale: defaultValues?.sale ?? undefined,
      limit: defaultValues?.limit ?? undefined,
      expires_at: defaultValues?.expiresAt?.date
        ? parse(
            defaultValues.expiresAt.date,
            "yyyy-MM-dd HH:mm:ss.SSSSSS",
            new Date()
          ).getTime()
        : undefined,
      is_active: defaultValues?.isActive ?? undefined,
      title: defaultValues?.title?.uz ?? undefined,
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
      title: data.title ?? null,
      limit: data.limit ?? null,
      price: data.price ?? 0,
      sale: data.sale ?? null,
      billing_cycle: data.billing_cycle ?? null,
      type: data.type ?? TariffType.BASE,
      is_active: data.is_active ?? true,
      expires_at: data.expires_at
        ? format(Number(data.expires_at), "dd.MM.yyyy")
        : null,
    };

    setIsLoading(true);

    apiClient({
      method: Boolean(defaultValues?.id) ? "PATCH" : "POST",
      url: url.submit,
      data: body,
    })
      .then(() => {
        window.location.href = url.redirect;
      })
      .catch(() => {})
      .finally(() => {
        setIsLoading(false);
      });
  };

  console.log({ errors });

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
            <Input placeholder="Paket nomi" {...field} error={!!errors.title} />
          )}
        />
      )}
      {(form.watch("type") === TariffType.BASE ||
        form.watch("type") === TariffType.POST ||
        form.watch("type") === TariffType.TOP) && (
        <Controller
          name="limit"
          control={control}
          render={({ field }) => (
            <NumericField
              {...field}
              onChange={() => {}}
              label={
                form.watch("type") === TariffType.BASE
                  ? "Oylik limit"
                  : "Davomiylik"
              }
              floatLabel
              onValueChange={({ floatValue }) =>
                field.onChange(Number(floatValue))
              }
              decimalScale={0}
              allowNegative={false}
              error={!!errors.limit}
              suffix={
                form.watch("type") === TariffType.POST ||
                form.watch("type") === TariffType.TOP
                  ? " kun"
                  : undefined
              }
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
                field.onChange(date ? date.getTime() : undefined);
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
