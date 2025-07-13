import React from "react";
import RichTextEditor from "@/apps/admin/components/RichTextEditor";
import UploadFile from "@/apps/admin/components/UploadFile";
import { PROPERTY_TYPES, SERVICE_TYPES } from "@/apps/admin/constants/options";
import Button from "@/components/ui/button";
import Input from "@/components/ui/input";
import { SelectField } from "@/components/ui/select";
import { AdditionalServiceCreateType } from "../types/additional-service.types";
import { Controller, useForm } from "react-hook-form";
import apiClient from "@/utils/api";

type FormValues = AdditionalServiceCreateType;

const defaultValues: FormValues = {
  announcement_type: "estate",
  title: {
    uz: "",
    ru: "",
    uzc: "",
  },
  description: {
    uz: "",
    ru: "",
    uzc: "",
  },
  image: "",
  price: "",
  type: "management",
  is_active: false,
};

type Props = {
  submitUrl: string;
};

const Form = ({ submitUrl }: Props) => {
  const { control, handleSubmit, watch } = useForm<FormValues>({
    defaultValues,
  });

  const onSubmit = (data: FormValues) => {
    apiClient
      .post(submitUrl, data)
      .then((res) => {
        console.log(res);
      })
      .catch((err) => {
        console.log(err);
      });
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
              value={field.value}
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
          name="sort"
          control={control}
          render={({ field }) => (
            <Input placeholder="Joylashuv tartibi" {...field} />
          )}
        />
      </div>
      <h3 className="heading-3 mb-4 mt-8">Xizmat rasmi</h3>
      <Controller
        name="image"
        control={control}
        render={({ field }) => (
          <UploadFile
            initialUploadedFile={field.value}
            uploadUrl="/web/admin/files"
            onUploadedFileChange={field.onChange}
          />
        )}
      />
      <h3 className="heading-3 mb-4 mt-8">Xizmat tavsifi</h3>
      <RichTextEditor />
      <div className="flex gap-4 mt-8">
        <Button type="submit" className="w-max">
          Tasdiqlash
        </Button>
        <Button type="button" className="w-max" variant="secondary">
          Bekor qilish
        </Button>
      </div>
    </form>
  );
};

export default Form;
