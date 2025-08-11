import React, { useState } from "react";
import { Controller, useForm } from "react-hook-form";
import Input from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { RadioGroup, RadioGroupItem } from "@/components/ui/radio-group";
import { zodResolver } from "@hookform/resolvers/zod";
import PasswordField from "@/apps/admin/components/PasswordField";
import { MultiSelectField } from "@/apps/admin/components/MultiSelectField";
import {
  FormValues,
  PartnerCreateType,
  PartnerServiceType,
  PartnerType,
  PartnerUpdateType,
} from "../types/partner.types";
import { AdditionalServiceType } from "../../additional-service/types/additional-service.types";
import apiClient from "@/utils/api";
import { redirectWithParams } from "@/apps/admin/utils/url";
import { getValidationSchema } from "../utils/form";

type Props = {
  url: {
    submit: string;
    redirect: string;
  };
  services: AdditionalServiceType[];
  service_type: PartnerServiceType;
  partner?: PartnerType;
  footer: ({ isLoading }: { isLoading: boolean }) => React.ReactNode;
};

const Form = ({ url, services, partner, footer, service_type }: Props) => {
  const isEdit = Boolean(partner);
  const [isLoading, setIsLoading] = useState<boolean>(false);

  const form = useForm<FormValues>({
    defaultValues: {
      type: service_type ?? "estate",
      services: partner?.services.map((service) => service.id.toString()) ?? [],
      full_name: partner?.fullName ?? "",
      login: partner?.login ?? "",
      password: "",
      password_confirmation: "",
      is_active: partner?.isActive ?? true,
    },
    resolver: zodResolver(getValidationSchema({ isEdit })),
  });

  const { control, handleSubmit, watch } = form;

  const onSubmit = (data: FormValues) => {
    const { type, password, password_confirmation, ...rest } = data;
    const createData: PartnerCreateType = {
      ...rest,
      password,
      password_confirmation,
      services: rest.services.map((service) => Number(service)),
    };

    const updateData: PartnerUpdateType = {
      ...rest,
      id: partner?.id,
      services: rest.services.map((service) => Number(service)),
    };

    setIsLoading(true);

    apiClient({
      method: isEdit ? "PATCH" : "POST",
      url: url.submit,
      data: isEdit ? updateData : createData,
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
              <RadioGroupItem id="estate" value="estate" />
              <Label htmlFor="estate">Ko’chmas mulk xizmatlari</Label>
            </div>
            <div className="flex items-center w-full gap-2">
              <RadioGroupItem id="car" value="car" />
              <Label htmlFor="car">Transport xizmatlari</Label>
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
            options={services
              .filter((service) => service.announcementType === watch("type"))
              .map((service) => ({
                label: service.title.uz,
                value: service.id.toString(),
              }))}
            placeholder="Xizmat turlarini biriktring"
          />
        )}
      />
      <Controller
        name="full_name"
        control={control}
        render={({ field }) => (
          <Input
            label="Korxona nomi yoki hamkor ismi-sharifi"
            {...field}
            floatLabel
          />
        )}
      />
      <Controller
        name="login"
        control={control}
        render={({ field }) => <Input label="Login" {...field} floatLabel />}
      />
      {!isEdit && (
        <>
          <Controller
            name="password"
            control={control}
            render={({ field }) => (
              <PasswordField
                type="password"
                label="Parol"
                {...field}
                floatLabel
              />
            )}
          />
          <Controller
            name="password_confirmation"
            control={control}
            render={({ field }) => (
              <PasswordField
                type="password"
                label="Parolni tasdiqlang"
                {...field}
                floatLabel
              />
            )}
          />
        </>
      )}
      {footer({ isLoading })}
    </form>
  );
};

export default Form;
