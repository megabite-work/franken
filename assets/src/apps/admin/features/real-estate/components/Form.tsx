import React, { useState } from "react";
import { Controller, useForm } from "react-hook-form";
import { Checkbox } from "@/components/ui/checkbox";
import Input from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { RadioGroup, RadioGroupItem } from "@/components/ui/radio-group";
import { zodResolver } from "@hookform/resolvers/zod";
import { PlusIcon } from "@/components/Icons";
import Button from "@/components/ui/button";
import Chip from "@/apps/admin/components/Chip";
import {
  AttributeCreateType,
  AttributeType,
  AttributeViewType,
} from "../types/real-estate.types";
import apiClient from "@/utils/api";
import { Loader2Icon } from "lucide-react";
import { getDefaultValues, validationSchema } from "../utils/form";
import { redirectWithParams } from "@/apps/admin/utils/url";

type Props = {
  url: {
    create?: string;
    edit?: string;
    redirect: string;
  };
  view_type?: AttributeViewType;
  category_id?: string;
  deal_type?: string;
  close: () => void;
  attribute?: AttributeType;
};

export type FormValues = AttributeCreateType & {
  parameter?: string;
};

const Form = ({
  url,
  view_type,
  category_id,
  deal_type,
  close,
  attribute,
}: Props) => {
  console.log({ attribute });
  const isEdit = Boolean(attribute);
  const [isLoading, setIsLoading] = useState<boolean>(false);

  const { control, handleSubmit, setValue, setFocus, getValues, watch } =
    useForm<FormValues>({
      defaultValues: getDefaultValues({
        view_type,
        category_id,
        deal_type: deal_type ?? "sale",
        attribute,
      }),
      resolver: zodResolver(validationSchema),
    });

  const values = watch();

  const onSubmit = (data: FormValues) => {
    setIsLoading(true);

    const { parameter, ...body } = data;

    const newBody = {
      ...body,
      deal_type: body.deal_type,
      category_id: Number(body.category_id),
      title: {
        uz: body.title.uz,
        ru: body.title.uz,
        uzc: body.title.uz,
      },
      attribute_values: body.attribute_values.map((item) => ({
        uz: item.uz,
        ru: item.uz,
        uzc: item.uz,
      })),
      is_active: data.is_active,
    };

    apiClient({
      url: isEdit ? url.edit : url.create,
      method: isEdit ? "PATCH" : "POST",
      data: isEdit ? newBody : [newBody],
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

  const onAdd = (event: React.MouseEvent<HTMLButtonElement>) => {
    event.preventDefault();

    const currentValues = getValues("attribute_values") || [];
    const newValue = getValues("parameter");

    if (newValue && newValue.trim()) {
      setValue("attribute_values", [
        ...currentValues,
        {
          uz: newValue.trim(),
          ru: "",
          uzc: "",
        },
      ]);
      setValue("parameter", "");
      setFocus("parameter");
    }
  };

  const onClose = (index: number) => {
    const current = getValues("attribute_values") || [];
    current.splice(index, 1);
    setValue("attribute_values", current);
  };

  return (
    <form
      onSubmit={handleSubmit(onSubmit)}
      className="flex flex-col gap-6 mt-2"
    >
      {(values.view_type === AttributeViewType.MAIN ||
        values.view_type === AttributeViewType.ADDITIONAL) && (
        <Controller
          name="view_type"
          control={control}
          render={({ field }) => (
            <RadioGroup
              value={field.value}
              onValueChange={field.onChange}
              className="flex gap-6"
              disabled={isEdit}
            >
              <div className="flex items-center gap-2">
                <RadioGroupItem
                  id={AttributeViewType.MAIN}
                  value={AttributeViewType.MAIN}
                />
                <Label htmlFor={AttributeViewType.MAIN}>Asosiy</Label>
              </div>
              <div className="flex items-center gap-2">
                <RadioGroupItem
                  id={AttributeViewType.ADDITIONAL}
                  value={AttributeViewType.ADDITIONAL}
                />
                <Label htmlFor={AttributeViewType.ADDITIONAL}>Qo'shimcha</Label>
              </div>
            </RadioGroup>
          )}
        />
      )}
      <Controller
        name="title.uz"
        control={control}
        render={({ field }) => <Input placeholder="Nomi" {...field} />}
      />
      <div className="flex gap-4">
        <div className="flex-1">
          <Controller
            name="parameter"
            control={control}
            render={({ field }) => (
              <Input placeholder="Parametr turini yozing" {...field} />
            )}
          />
        </div>
        <Button
          size="icon"
          className="h-12 w-12"
          onClick={onAdd}
          disabled={!watch("parameter")}
        >
          <PlusIcon className="size-6 text-white" />
        </Button>
      </div>
      {watch("attribute_values").length > 0 && (
        <ul className="flex flex-wrap gap-2">
          {watch("attribute_values").map((item, index) => (
            <li key={index}>
              <Chip label={item.uz} onClose={() => onClose(index)} />
            </li>
          ))}
        </ul>
      )}
      {(values.view_type === AttributeViewType.MAIN ||
        values.view_type === AttributeViewType.ADDITIONAL) && (
        <div className="flex flex-col gap-2">
          <Controller
            name="has_other"
            control={control}
            render={({ field }) => (
              <div className="flex items-center gap-3">
                <Checkbox
                  id="has_other"
                  checked={field.value}
                  onCheckedChange={field.onChange}
                />
                <Label htmlFor="has_other">"Boshqa" parametri</Label>
              </div>
            )}
          />
          <Controller
            name="is_multiple_select"
            control={control}
            render={({ field }) => (
              <div className="flex items-center gap-3">
                <Checkbox
                  id="is_multiple_select"
                  checked={field.value}
                  onCheckedChange={field.onChange}
                />
                <Label htmlFor="is_multiple_select">
                  Bir vaqtda bir nechta tanlov
                </Label>
              </div>
            )}
          />
        </div>
      )}
      <div className="flex justify-end gap-3 mt-6">
        <Button
          type="button"
          variant="secondary"
          className="w-max"
          onClick={close}
        >
          Bekor qilish
        </Button>
        <Button type="submit" className="w-max" disabled={isLoading}>
          Tasdiqlash
          {isLoading && <Loader2Icon className="animate-spin size-6" />}
        </Button>
      </div>
    </form>
  );
};

export default Form;
