import React, { useState } from "react";
import UploadFile from "@/apps/admin/components/UploadFile";
import Button from "@/components/ui/button";
import Input from "@/components/ui/input";
import { Banner, FormValues } from "../types/banner.types";
import { Controller, useForm } from "react-hook-form";
import { zodResolver } from "@hookform/resolvers/zod";
import { validationSchema } from "../utils/form";
import NumericField from "@/apps/admin/components/NumericField";
import apiClient from "@/utils/api";
import { Loader2Icon } from "lucide-react";

type Props = {
  banner?: Banner;
  url: {
    redirect: string;
    submit: string;
  };
};

const Form = ({ banner, url }: Props) => {
  const [isLoading, setIsLoading] = useState<boolean>(false);

  const {
    control,
    handleSubmit,
    formState: { errors },
  } = useForm<FormValues>({
    resolver: zodResolver(validationSchema),
    defaultValues: {
      title: banner?.title ?? "",
      link: banner?.link ?? "",
      image: banner?.image ?? "",
      sort: banner?.sort ?? undefined,
      is_active: banner?.is_active ?? true,
    },
  });

  const onSubmit = (data: FormValues) => {
    setIsLoading(true);

    apiClient({
      method: banner ? "PATCH" : "POST",
      url: url.submit,
      data,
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
    <form onSubmit={handleSubmit(onSubmit)}>
      <div className="max-w-[374px] flex flex-col gap-4">
        <Controller
          control={control}
          name="title"
          render={({ field }) => <Input placeholder="Banner nomi" {...field} />}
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
        <Controller
          control={control}
          name="link"
          render={({ field }) => <Input placeholder="Havola" {...field} />}
        />
      </div>
      <h3 className="heading-3 mb-4 mt-8">Rasmi</h3>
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
      <div className="flex gap-4 mt-8">
        <Button type="submit" className="w-max" disabled={isLoading}>
          {isLoading && <Loader2Icon className="size-5 animate-spin" />}
          Tasdiqlash
        </Button>
        <Button className="w-max" variant="secondary" asChild>
          <a href="javascript:history.back()">Bekor qilish</a>
        </Button>
      </div>
    </form>
  );
};

export default Form;
