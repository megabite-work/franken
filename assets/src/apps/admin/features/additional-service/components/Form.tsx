import React, { useState } from "react";
import { Controller, useForm } from "react-hook-form";
import { zodResolver } from "@hookform/resolvers/zod";

import RichTextEditor from "@/apps/admin/components/RichTextEditor";
import UploadFile from "@/apps/admin/components/UploadFile";
import { PROPERTY_TYPES, SERVICE_TYPES } from "@/apps/admin/constants/options";
import Button from "@/components/ui/button";
import Input from "@/components/ui/input";
import { SelectField } from "@/components/ui/select";
import apiClient from "@/utils/api";
import NumericField from "@/apps/admin/components/NumericField";
import PriceField from "@/apps/admin/components/PriceField";
import { cn } from "@/lib/utils";
import {
  AdditionalServiceType,
  FormValues,
} from "../types/additional-service.types";
import { validationSchema } from "../utils/form";
import { redirectWithParams } from "@/apps/admin/utils/url";

type Props = {
  url: {
    submit: string;
    redirect: string;
  };
  service?: AdditionalServiceType;
  announcement_type?: string;
};

const Form = ({ url, service, announcement_type = "estate" }: Props) => {
  const [isLoading, setIsLoading] = useState<boolean>(false);

  const defaultValues: FormValues = {
    announcement_type: service?.announcementType || announcement_type,
    type: service?.type || "management",
    title: {
      uz: service?.title?.uz || "",
      ru: service?.title?.ru || "",
      uzc: service?.title?.uzc || "",
    },
    description: {
      uz: service?.description?.uz || "",
      ru: service?.description?.ru || "",
      uzc: service?.description?.uzc || "",
    },
    image: service?.image || "",
    price: `${service?.price ?? ""}`,
    sort: service?.sort,
    is_active: service?.isActive ?? true,
  };

  const {
    control,
    handleSubmit,
    formState: { errors },
  } = useForm<FormValues>({
    defaultValues,
    resolver: zodResolver(validationSchema),
  });

  const onSubmit = (data: FormValues) => {
    setIsLoading(true);

    const body: FormValues = {
      ...data,
      title: {
        uz: data.title.uz,
        ru: data.title.uz,
        uzc: data.title.uz,
      },
      description: {
        uz: data.description.uz,
        ru: data.description.uz,
        uzc: data.description.uz,
      },
      price: `${data.price}`,
    };

    apiClient({
      url: url.submit,
      method: Boolean(service?.id) ? "PATCH" : "POST",
      data: body,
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

  const onCancel = () => {
    window.history.back();
  };

  return (
    <form onSubmit={handleSubmit(onSubmit)}>
      <div className="max-w-[374px] flex flex-col gap-4">
        <Controller
          name="announcement_type"
          control={control}
          render={({ field }) => (
            <SelectField
              placeholder="Mulk turi"
              options={PROPERTY_TYPES}
              value={field.value}
              onValueChange={field.onChange}
            />
          )}
        />
        <Controller
          name="type"
          control={control}
          render={({ field }) => (
            <SelectField
              placeholder="Xizmat turi"
              options={SERVICE_TYPES}
              value={field.value || undefined}
              onValueChange={field.onChange}
            />
          )}
        />
        <Controller
          name="title.uz"
          control={control}
          render={({ field }) => <Input placeholder="Xizmat nomi" {...field} />}
        />
        <Controller
          name="price"
          control={control}
          render={({ field: { onChange, ...field } }) => (
            <PriceField
              placeholder="Narxi"
              {...field}
              onValueChange={(value) => onChange(value.value)}
            />
          )}
        />
        <Controller
          name="sort"
          control={control}
          render={({ field: { onChange, ...field } }) => (
            <NumericField
              placeholder="Joylashuv tartibi"
              {...field}
              onValueChange={(value) => onChange(value.floatValue)}
            />
          )}
        />
      </div>
      <h3 className="heading-3 mb-4 mt-8">Xizmat rasmi</h3>
      <div>
        <Controller
          name="image"
          control={control}
          render={({ field }) => (
            <UploadFile
              initialUploadedFile={field.value}
              onUploadedFileChange={field.onChange}
            />
          )}
        />
        {errors.image && (
          <p className="text-xs text-red-800 mt-[2px]">Upload file</p>
        )}
      </div>
      <h3 className="heading-3 mb-4 mt-8">Xizmat tavsifi</h3>
      <Controller
        name="description.uz"
        control={control}
        render={({ field }) => (
          <RichTextEditor
            {...field}
            classes={{
              container: cn({
                "border-[2px] border-primary ring-[4px] ring-primary/30":
                  !!errors.description?.uz,
              }),
            }}
          />
        )}
      />
      <div className="flex gap-4 mt-8">
        <Button type="submit" className="w-max" disabled={isLoading}>
          {isLoading ? "Yuklanmoqda..." : "Tasdiqlash"}
        </Button>
        <Button
          type="button"
          className="w-max"
          variant="secondary"
          onClick={onCancel}
        >
          Bekor qilish
        </Button>
      </div>
    </form>
  );
};

export default Form;
