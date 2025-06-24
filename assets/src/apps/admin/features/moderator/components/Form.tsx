import React from "react";
import { Controller, useForm } from "react-hook-form";
import { z, ZodType } from "zod";
import { Checkbox } from "@/components/ui/checkbox";
import Input from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { RadioGroup, RadioGroupItem } from "@/components/ui/radio-group";
import { zodResolver } from "@hookform/resolvers/zod";
import { Option } from "@/types";
import { cn } from "@/lib/utils";
import PasswordField from "@/apps/admin/components/PasswordField";

type Props = {
  footer: React.ReactNode;
};

type FormValues = {
  type: "ad-posting" | "service";
  parameters: string[];
  fullName: string;
  login: string;
  password: string;
  confirmPassword: string;
};

const validationSchema: ZodType<FormValues> = z.object({
  type: z.enum(["ad-posting", "service"]),
  parameters: z.array(z.string().min(1)),
  fullName: z.string().min(1),
  login: z.string().min(1),
  password: z.string().min(1),
  confirmPassword: z.string().min(1),
});

const postAddParameters: Option[] = [
  {
    value: "1",
    label: "Mulk sotuvi",
  },
  {
    value: "2",
    label: "Transport sotuvi",
  },
  {
    value: "3",
    label: "Mulk ijarasi",
  },
  {
    value: "4",
    label: "Transport ijarasi",
  },
];

const serviceParameters: Option[] = [
  {
    value: "5",
    label: "Ko’chmas mulk xizmatlari",
  },
  {
    value: "6",
    label: "Transport xizmatlari",
  },
];

const Form = ({ footer }: Props) => {
  const form = useForm<FormValues>({
    defaultValues: {
      type: "ad-posting",
      parameters: [],
      fullName: "",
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
              form.setValue("parameters", []);
            }}
            className="flex gap-4"
          >
            <div className="flex items-center w-full gap-2">
              <RadioGroupItem id="ad-posting" value="ad-posting" />
              <Label htmlFor="ad-posting">E’lon joylashtirish</Label>
            </div>
            <div className="flex items-center w-full gap-2">
              <RadioGroupItem id="service" value="service" />
              <Label htmlFor="service">Qo’shimcha xizmatlar</Label>
            </div>
          </RadioGroup>
        )}
      />
      <div
        className={cn("grid grid-cols-2 gap-4", {
          "grid-cols-1": form.watch("type") === "service",
        })}
      >
        {(form.watch("type") === "ad-posting"
          ? postAddParameters
          : serviceParameters
        ).map((item, index) => (
          <Controller
            key={index}
            name="parameters"
            control={control}
            render={({ field }) => (
              <div className="flex items-center gap-3">
                <Checkbox
                  id={`parameters.${index}`}
                  value={item.value}
                  checked={field.value.includes(item.value)}
                  onCheckedChange={(checked) => {
                    if (checked) {
                      form.setValue("parameters", [
                        ...form.getValues("parameters"),
                        item.value,
                      ]);
                      return;
                    }

                    form.setValue(
                      "parameters",
                      form
                        .getValues("parameters")
                        .filter((value) => value !== item.value)
                    );
                  }}
                />
                <Label htmlFor={`parameters.${index}`}>{item.label}</Label>
              </div>
            )}
          />
        ))}
      </div>
      <Input label="Ism-sharif" {...register("fullName")} autoFocus floatLabel />
      <Input label="Login" {...register("login")} floatLabel />
      <PasswordField type="password" label="Parol" {...register("password")} floatLabel />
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
