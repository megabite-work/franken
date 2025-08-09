import React, { useState } from "react";
import { Controller, useForm } from "react-hook-form";
import { Checkbox } from "@/components/ui/checkbox";
import Input from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { RadioGroup, RadioGroupItem } from "@/components/ui/radio-group";
import { zodResolver } from "@hookform/resolvers/zod";
import PasswordField from "@/apps/admin/components/PasswordField";
import { FormValues, ModeratorType } from "../types/moderator.types";
import { ANNOUNCEMENT_TYPES } from "@/apps/admin/constants/options";
import { getValidationSchema } from "../utils/form";
import apiClient from "@/utils/api";
import { cn } from "@/lib/utils";
import { redirectWithParams } from "@/apps/admin/utils/url";

type Props = {
  url: {
    submit: string;
    redirect: string;
  };
  renderFooter: ({ isLoading }: { isLoading: boolean }) => React.ReactNode;
  defaultValues?: Partial<FormValues>;
  isEdit?: boolean;
};

const Form = ({ url, renderFooter, defaultValues, isEdit = false }: Props) => {
  const [isLoading, setIsLoading] = useState<boolean>(false);

  const form = useForm<FormValues>({
    defaultValues: {
      types: defaultValues?.types || [ModeratorType.ANNOUNCEMENT],
      scopes: defaultValues?.scopes || [],
      full_name: defaultValues?.full_name || "",
      login: defaultValues?.login || "",
      password: defaultValues?.password || "",
      password_confirmation: "",
      is_active: defaultValues?.is_active || true,
    },
    resolver: zodResolver(getValidationSchema({ isEdit })),
  });

  const { control, register, handleSubmit } = form;
  const [type] = form.watch("types");

  const onSubmit = (data: FormValues) => {
    setIsLoading(true);

    const { password, password_confirmation, ...updateBody } = data;

    const createBody = {
      ...updateBody,
      password,
      password_confirmation,
    };

    apiClient({
      url: url.submit,
      method: isEdit ? "PATCH" : "POST",
      data: isEdit ? updateBody : createBody,
    })
      .then(() => {
        redirectWithParams({
          pathname: url.redirect,
          params: {},
        });
      })
      .catch(() => {})
      .finally(() => {
        setIsLoading(false);
      });
  };

  return (
    <form
      onSubmit={handleSubmit(onSubmit)}
      className="flex flex-col gap-6 mt-2"
    >
      <Controller
        name="types.0"
        control={control}
        render={({ field }) => (
          <RadioGroup
            value={field.value}
            onValueChange={(e) => {
              form.setValue("types.0", e as ModeratorType);
              form.setValue("scopes", []);
            }}
            className="flex gap-4"
          >
            <div className="flex items-center w-full gap-2">
              <RadioGroupItem
                id={ModeratorType.ANNOUNCEMENT}
                value={ModeratorType.ANNOUNCEMENT}
              />
              <Label htmlFor={ModeratorType.ANNOUNCEMENT}>
                E’lon joylashtirish
              </Label>
            </div>
            <div className="flex items-center w-full gap-2">
              <RadioGroupItem
                id={ModeratorType.SERVICE}
                value={ModeratorType.SERVICE}
              />
              <Label htmlFor={ModeratorType.SERVICE}>
                Qo’shimcha xizmatlar
              </Label>
            </div>
          </RadioGroup>
        )}
      />

      <div
        className={cn(
          "grid grid-cols-2 gap-4",
          type === ModeratorType.SERVICE && "grid-cols-1"
        )}
      >
        {ANNOUNCEMENT_TYPES.filter((item) => {
          if (type === ModeratorType.SERVICE) {
            return (
              item.value === "estate_service" || item.value === "car_service"
            );
          }

          return (
            item.value !== "estate_service" && item.value !== "car_service"
          );
        }).map((item, index) => (
          <Controller
            key={index}
            name="scopes"
            control={control}
            render={({ field }) => (
              <div className="flex items-center gap-3">
                <Checkbox
                  id={`scopes.${index}`}
                  value={item.value}
                  checked={field.value.includes(item.value)}
                  onCheckedChange={(checked) => {
                    if (checked) {
                      form.setValue("scopes", [
                        ...form.getValues("scopes"),
                        item.value,
                      ]);
                      return;
                    }

                    form.setValue(
                      "scopes",
                      form
                        .getValues("scopes")
                        .filter((value) => value !== item.value)
                    );
                  }}
                />
                <Label htmlFor={`scopes.${index}`}>{item.label}</Label>
              </div>
            )}
          />
        ))}
      </div>
      <Input
        label="Ism-sharif"
        {...register("full_name")}
        autoFocus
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
        {...register("password_confirmation")}
        floatLabel
      />
      {renderFooter({ isLoading })}
    </form>
  );
};

export default Form;
