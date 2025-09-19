import React, { useState } from "react";
import { Controller, useForm } from "react-hook-form";
import Input from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { RadioGroup, RadioGroupItem } from "@/components/ui/radio-group";
import { zodResolver } from "@hookform/resolvers/zod";
import { PlusIcon } from "@/components/Icons";
import Button from "@/components/ui/button";
import Chip from "@/components/Chip";
import { AttributeUpdatePayload, Attribute } from "../types/real-estate.types";
import apiClient from "@/utils/api";
import { Loader2Icon } from "lucide-react";
import {
  getDefaultValues,
  isHiddenOtherField,
  validationSchema,
} from "../utils/form";
import { redirectWithParams } from "@/apps/admin/utils/url";
import { Checkbox } from "@/components/ui/checkbox";
import { Option } from "@/types";

type Props = {
  url: {
    edit?: string;
    redirect: string;
  };
  close: () => void;
  attribute?: Attribute;
  input_types: Option[];
};

export type FormValues = AttributeUpdatePayload & {
  parameter?: string;
};

const Form = ({ url, close, attribute, input_types }: Props) => {
  const [isLoading, setIsLoading] = useState<boolean>(false);

  const { control, handleSubmit, setValue, setFocus, getValues, watch } =
    useForm<FormValues>({
      defaultValues: getDefaultValues({
        attribute,
      }),
      resolver: zodResolver(validationSchema),
    });

  const formValues = watch();

  const onUpdateParameterStatus = (index: number, isActive: boolean) => {
    const newValues = formValues.values.map((item, idx) => ({
      ...item,
      is_active: idx === index ? isActive : item.is_active,
    }));

    setValue("values", newValues);
  };

  const onSubmit = (data: FormValues) => {
    setIsLoading(true);

    const { parameter, ...body } = data;

    const newBody: AttributeUpdatePayload = {
      ...body,
      values: body.values,
      type: body.type,
      has_other_field: body.has_other_field,
    };

    apiClient({
      url: url.edit,
      method: "PATCH",
      data: newBody,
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

    const currentValues = getValues("values") || [];
    const newValue = getValues("parameter");

    if (newValue && newValue.trim()) {
      setValue("values", [
        ...currentValues,
        { title: newValue.trim(), is_active: true },
      ]);
      setValue("parameter", "");
      setFocus("parameter");
    }
  };

  const onClose = (index: number) => {
    const current = getValues("values") || [];
    current.splice(index, 1);
    setValue("values", current);
  };

  return (
    <form
      onSubmit={handleSubmit(onSubmit)}
      className="flex flex-col gap-6 mt-2"
    >
      <Input placeholder="Nomi" value={attribute?.nameUz} disabled />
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
      {formValues.values.length > 0 && (
        <ul className="flex flex-wrap gap-2">
          {formValues.values.map((item, index) => (
            <li key={index}>
              <Chip
                label={item.title}
                onClose={() => onClose(index)}
                icon={{
                  name: item.is_active ? "pause" : "play",
                  className: "size-4 text-inherit",
                  onClick: () =>
                    onUpdateParameterStatus(index, !item.is_active),
                }}
              />
            </li>
          ))}
        </ul>
      )}
      <Controller
        name="type"
        control={control}
        render={({ field }) => (
          <RadioGroup
            value={field.value}
            onValueChange={field.onChange}
            className="flex flex-col gap-6"
          >
            {input_types.map((item) => (
              <div key={item.value} className="flex items-center gap-2">
                <RadioGroupItem id={item.value} value={item.value} />
                <Label htmlFor={item.value}>{item.label}</Label>
              </div>
            ))}
          </RadioGroup>
        )}
      />
      {!isHiddenOtherField(attribute) && (
        <Controller
          name="has_other_field"
          control={control}
          render={({ field }) => (
            <div className="flex items-center gap-3">
              <Checkbox
                id="has_other_field"
                checked={field.value}
                onCheckedChange={field.onChange}
              />
              <Label htmlFor="has_other_field">"Boshqa" parametri</Label>
            </div>
          )}
        />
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
