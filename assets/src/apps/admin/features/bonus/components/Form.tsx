import React, { useState } from "react";
import { Controller, useForm } from "react-hook-form";
import { Loader2Icon } from "lucide-react";
import NumericField from "@/apps/admin/components/NumericField";
import Button from "@/components/ui/button";
import { Bonus, BonusesUpdatePayload, FormValues } from "../types/bonus.types";
import { zodResolver } from "@hookform/resolvers/zod";
import { validationSchema } from "../utils/form";
import apiClient from "@/utils/api";

type Props = {
  bonuses?: Bonus[];
  url: {
    redirect: string;
    submit: string;
  };
};

const Form = ({ bonuses = [], url }: Props) => {
  const [isLoading, setIsLoading] = useState<boolean>(false);

  const { control, handleSubmit } = useForm<FormValues>({
    defaultValues: {
      items: bonuses,
    },
    resolver: zodResolver(validationSchema),
  });

  const onSubmit = (data: FormValues) => {
    setIsLoading(true);

    const payload: BonusesUpdatePayload = data.items.map((item) => ({
      id: item.id,
      value: item.value,
    }));

    apiClient({
      method: "PATCH",
      url: url.submit,
      data: payload,
    })
      .then(() => {
        window.location.href = url.redirect;
      })
      .catch(() => {})
      .finally(() => {
        setIsLoading(false);
      });
  };

  return (
    <form className="flex flex-col gap-6" onSubmit={handleSubmit(onSubmit)}>
      {bonuses.map((bonus, index) => (
        <Controller
          key={bonus.key}
          control={control}
          name={`items.${index}.value`}
          render={({ field: { onChange, ...field } }) => (
            <NumericField
              label={bonus.title}
              floatLabel
              {...field}
              onValueChange={(value) => onChange(value.value)}
            />
          )}
        />
      ))}
      <div className="flex gap-4">
        <Button className="w-max" variant="secondary" asChild>
          <a href="javascript:history.back()">Bekor qilish</a>
        </Button>
        <Button type="submit" className="w-max" disabled={isLoading}>
          {isLoading && <Loader2Icon className="size-5 animate-spin" />}
          O’zgarishlarni saqlash
        </Button>
      </div>
    </form>
  );
};

export default Form;
