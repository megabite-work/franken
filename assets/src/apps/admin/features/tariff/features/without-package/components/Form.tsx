import React from "react";
import { Controller, useForm } from "react-hook-form";
import { z, ZodType } from "zod";
import { zodResolver } from "@hookform/resolvers/zod";
import PriceField from "@/apps/admin/components/PriceField";
import DiscountField from "@/apps/admin/components/DiscountField";
import { cn } from "@/lib/utils";

type Props = {
  footer: React.ReactNode;
  className?: string;
};

type FormValues = {
  price: number | "";
  discount: number | "";
};

const validationSchema: ZodType<FormValues> = z.object({
  price: z.number().min(1),
  discount: z.number().min(1),
});

const Form = ({ footer, className }: Props) => {
  const form = useForm<FormValues>({
    defaultValues: {
      price: "",
      discount: "",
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
        name="price"
        control={control}
        render={({ field }) => (
          <PriceField
            {...field}
            onChange={() => {}}
            label="1 ta e’lon uchun narx"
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
      {footer}
    </form>
  );
};

export default Form;
