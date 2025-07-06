import React, { useState } from "react";
import { Controller, useForm } from "react-hook-form";
import { z, ZodType } from "zod";
import { toast } from "sonner";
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
  AttributeViewType,
} from "../types/real-estate.types";
import apiClient from "@/utils/api";

type Props = {
  url: {
    create: string;
  };
  type: AttributeViewType;
  category_id?: number;
  service_id?: number;
  close: () => void;
};

type FormValues = AttributeCreateType & {
  parameter?: string;
};

const validationSchema: ZodType<FormValues> = z.object({
  view_type: z.nativeEnum(AttributeViewType),
  title: z.object({
    uz: z.string().min(1),
    ru: z.string().optional(),
    uzc: z.string().optional(),
  }),
  parameter: z.string().optional(),
  attribute_values: z
    .array(
      z.object({
        uz: z.string().min(1),
        ru: z.string().optional(),
        uzc: z.string().optional(),
      })
    )
    .min(1),
  has_other: z.boolean().optional(),
  has_comment: z.boolean().optional(),
  is_multiple_select: z.boolean().optional(),
  category_id: z.number().optional().or(z.string().optional()),
  service_id: z.number().optional().or(z.string().optional()),
  type: z.string().optional(),
  position: z.number().optional(),
  is_active: z.boolean().optional(),
});

const Form = ({ url, type, category_id, service_id, close }: Props) => {
  const [isLoading, setIsLoading] = useState<boolean>(false);

  const form = useForm<FormValues>({
    defaultValues: {
      view_type: AttributeViewType.MAIN,
      title: {
        uz: "",
        ru: "",
        uzc: "",
      },
      attribute_values: [],
      category_id,
      service_id,
      type,
    },
    resolver: zodResolver(validationSchema),
  });

  const { control, register, handleSubmit } = form;

  const onSubmit = (data: FormValues) => {
    setIsLoading(true);

    toast.promise(apiClient.post(url.create, data), {
      loading: "Creating...",
      success: () => {
        return "Created successfully";
      },
      error: (error) => {
        return error.response.data.message || "Something went wrong";
      },
      finally: () => {
        setIsLoading(false);
      },
    });
  };

  const onAdd = (event: React.MouseEvent<HTMLButtonElement>) => {
    event.preventDefault();

    const currentValues = form.getValues("attribute_values") || [];
    const newValue = form.getValues("parameter");

    if (newValue && newValue.trim()) {
      form.setValue("attribute_values", [
        ...currentValues,
        {
          uz: newValue.trim(),
          ru: "",
          uzc: "",
        },
      ]);
      form.setValue("parameter", "");
      form.setFocus("parameter");
    }
  };

  const onClose = (index: number) => {
    const current = form.getValues("attribute_values") || [];
    current.splice(index, 1);
    form.setValue("attribute_values", current);
  };

  return (
    <form
      onSubmit={handleSubmit(onSubmit)}
      className="flex flex-col gap-6 mt-2"
    >
      <Controller
        name="view_type"
        control={control}
        render={({ field }) => (
          <RadioGroup
            value={field.value}
            onValueChange={field.onChange}
            className="flex gap-6"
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
      <Input placeholder="Nomi" {...register("title.uz")} />
      <div className="flex gap-4">
        <div className="flex-1">
          <Input
            placeholder="Parametr turini yozing"
            {...register("parameter")}
          />
        </div>
        <Button
          size="icon"
          className="h-12 w-12"
          onClick={onAdd}
          disabled={!form.watch("parameter")}
        >
          <PlusIcon className="size-6 text-white" />
        </Button>
      </div>
      {form.watch("attribute_values").length > 0 && (
        <ul className="flex flex-wrap gap-2">
          {form.watch("attribute_values").map((item, index) => (
            <li key={index}>
              <Chip label={item.uz} onClose={() => onClose(index)} />
            </li>
          ))}
        </ul>
      )}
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
        </Button>
      </div>
    </form>
  );
};

export default Form;
