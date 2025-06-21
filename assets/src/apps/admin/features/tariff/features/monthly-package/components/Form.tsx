import React from "react";
import { Controller, useForm } from "react-hook-form";
import { z, ZodType } from "zod";
import Input from "@/components/ui/input";
import { zodResolver } from "@hookform/resolvers/zod";
import DatepickerField from "@/apps/admin/components/DatepickerField";
import PriceField from "@/apps/admin/components/PriceField";
import DiscountField from "@/apps/admin/components/DiscountField";
import NumericField from "@/apps/admin/components/NumericField";
import { cn } from "@/lib/utils";

type Props = {
  footer: React.ReactNode;
  className?: string;
};

type FormValues = {
  name?: string;
  limit: number | "";
  price: number | "";
  discount: number | "";
  expired: number | "";
};

const validationSchema: ZodType<FormValues> = z.object({
  name: z.string().min(1),
  limit: z.number().min(1),
  price: z.number().min(1),
  discount: z.number().min(1),
  expired: z.number().min(1),
});

const Form = ({ footer, className }: Props) => {
  const form = useForm<FormValues>({
    defaultValues: {
      name: "",
      limit: "",
      price: "",
      discount: "",
      expired: new Date().getTime() ?? "",
    },
    resolver: zodResolver(validationSchema),
  });

  const { handleSubmit, setValue, watch, control } = form;

  const onSubmit = (data: FormValues) => {
    console.log(data);
  };

  return (
    <form
      onSubmit={handleSubmit(onSubmit)}
      className={cn("flex flex-col gap-6", className)}
    >
      <Controller
        name="name"
        control={control}
        render={({ field }) => (
          <Input {...field} label="Paket nomi" floatLabel />
        )}
      />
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
          />
        )}
      />
      <Controller
        name="price"
        control={control}
        render={({ field }) => (
          <PriceField
            {...field}
            onChange={() => {}}
            label="Narxi"
            floatLabel
            onValueChange={({ floatValue }) =>
              field.onChange(Number(floatValue))
            }
          />
        )}
      />
      <Controller
        name="discount"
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
          />
        )}
      />
      <DatepickerField
        name="expired"
        label="Muddati"
        floatLabel
        date={watch("expired") ? new Date(watch("expired")!) : undefined}
        setDate={(date) => setValue("expired", date?.getTime() ?? "")}
      />
      {footer}
    </form>
  );
};

export default Form;
