import React from "react";
import { Controller, useForm } from "react-hook-form";
import { z, ZodType } from "zod";
import Input from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { RadioGroup, RadioGroupItem } from "@/components/ui/radio-group";
import { zodResolver } from "@hookform/resolvers/zod";
import PasswordField from "@/apps/admin/components/PasswordField";
import { MultiSelectField } from "@/apps/admin/components/MultiSelectField";
import { REAL_ESTATE_SERVICES } from "@/apps/admin/constants/options";

type Props = {
  footer: React.ReactNode;
};

type FormValues = {
  type: "real-estate" | "vehicle";
  services: string[];
  name: string;
  login: string;
  password: string;
  confirmPassword: string;
};

const validationSchema: ZodType<FormValues> = z.object({
  type: z.enum(["real-estate", "vehicle"]),
  services: z.array(z.string()),
  name: z.string().min(1),
  login: z.string().min(1),
  password: z.string().min(1),
  confirmPassword: z.string().min(1),
});

const Form = ({ footer }: Props) => {
  const form = useForm<FormValues>({
    defaultValues: {
      type: "real-estate",
      services: [],
      name: "",
      login: "",
      password: "",
      confirmPassword: "",
    },
    resolver: zodResolver(validationSchema),
  });

  const { control, register, handleSubmit } = form;

  const onSubmit = (data: FormValues) => {
    console.log(data);
  };

  return (
    <form
      onSubmit={handleSubmit(onSubmit)}
      className="flex flex-col gap-6 mt-2"
    >
      <Controller
        name="type"
        control={control}
        render={({ field }) => (
          <RadioGroup
            value={field.value}
            onValueChange={(e) => {
              field.onChange(e);
            }}
            className="flex gap-4"
          >
            <div className="flex items-center w-full gap-2">
              <RadioGroupItem id="real-estate" value="real-estate" />
              <Label htmlFor="real-estate">Ko’chmas mulk xizmatlari</Label>
            </div>
            <div className="flex items-center w-full gap-2">
              <RadioGroupItem id="vehicle" value="vehicle" />
              <Label htmlFor="vehicle">Transport xizmatlari</Label>
            </div>
          </RadioGroup>
        )}
      />
      <Controller
        name="services"
        control={control}
        render={({ field }) => (
          <MultiSelectField
            values={field.value}
            onChange={field.onChange}
            options={REAL_ESTATE_SERVICES}
            placeholder="Xizmat turlarini biriktring"
          />
        )}
      />
      <Input
        label="Korxona nomi yoki hamkor ismi-sharifi"
        {...register("name")}
        floatLabel
      />
      <Input label="Login" {...register("login")} floatLabel />
      <PasswordField
        type="password"
        label="Parol"
        {...register("password")}
        floatLabel
      />
      <PasswordField
        type="password"
        label="Parolni tasdiqlang"
        {...register("confirmPassword")}
        floatLabel
      />
      {footer}
    </form>
  );
};

export default Form;
