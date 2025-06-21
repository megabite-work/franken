import React from "react";
import { useForm } from "react-hook-form";
import { z, ZodType } from "zod";
import Input from "@/components/ui/input";
import { zodResolver } from "@hookform/resolvers/zod";
import DatepickerField from "@/apps/admin/components/DatepickerField";

type Props = {
  footer: React.ReactNode;
};

type FormValues = {
  name?: string;
  limit?: number;
  price?: number;
  discount?: number;
  duration?: number;
};

const validationSchema: ZodType<FormValues> = z.object({
  name: z.string().min(1),
  limit: z.number().min(1),
  price: z.number().min(1),
  discount: z.number().min(1),
  duration: z.number().min(1),
});

const Form = ({ footer }: Props) => {
  const form = useForm<FormValues>({
    defaultValues: {
      duration: new Date().getTime(),
    },
    resolver: zodResolver(validationSchema),
  });

  const { register, handleSubmit, setValue, watch } = form;

  const onSubmit = (data: FormValues) => {
    console.log(data);
  };

  return (
    <form
      onSubmit={handleSubmit(onSubmit)}
      className="flex flex-col gap-6 mt-2"
    >
      <Input label="Paket nomi" floatLabel {...register("name")} />
      <Input label="Oylik limit" floatLabel {...register("limit")} />
      <Input label="Narxi" floatLabel {...register("price")} />
      <Input label="Chegirma" floatLabel {...register("discount")} />
      <DatepickerField
        name="duration"
        label="Muddati"
        floatLabel
        date={watch("duration") ? new Date(watch("duration")!) : undefined}
        setDate={(date) => setValue("duration", date?.getTime())}
      />
      {footer}
    </form>
  );
};

export default Form;
