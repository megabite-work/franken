import React, { useState } from "react";
import Button from "@/components/ui/button";
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from "@/components/ui/dialog";
import apiClient from "@/utils/api";
import { Loader2 } from "lucide-react";
import { redirectWithParams } from "@/apps/admin/utils/url";
import { PencilIcon, PlusIcon } from "@/components/Icons";
import Input from "@/components/ui/input";
import { Controller, useForm } from "react-hook-form";
import Chip from "@/components/Chip";

type Props = {
  url: {
    submit: string;
    redirect?: string;
  };
  name: string;
  label?: string;
  defaultValues?: string[]
  disabled?: boolean;
};

type FormValues = {
  parameter?: string;
  values: string[];
};



const EditButton = ({ url, name, label,  defaultValues: initialValues = [], disabled }: Props) => {
  const [open, setOpen] = useState<boolean>(false);
  const [isLoading, setIsLoading] = useState<boolean>(false);

  const defaultValues: FormValues = {
    parameter: "",
    values: initialValues,
  };

  const { control, watch, getValues, setValue, setFocus, handleSubmit } =
    useForm<FormValues>({
      defaultValues,
    });
  const formValues = watch();

  const onAdd = (event: React.MouseEvent<HTMLButtonElement>) => {
    event.preventDefault();

    const currentValues = getValues("values") || [];
    const newValue = getValues("parameter");

    if (newValue && newValue.trim()) {
      setValue("values", [...currentValues, newValue.trim()]);
      setValue("parameter", "");
      setFocus("parameter");
    }
  };

  const onClose = (index: number) => {
    const current = getValues("values") || [];
    current.splice(index, 1);
    setValue("values", current);
  };

  const onSubmit = (data: FormValues) => {
    setIsLoading(true);

    const body = {
      [name]: data.values,
    }

    apiClient
      .patch(url.submit, body)
      .then(() => {
        if(url.redirect) {
          redirectWithParams({
            params: {},
            pathname: url.redirect,
          });

          return;
        }

        window.location.reload();
      })
      .catch(() => {})
      .finally(() => {
        setIsLoading(false);
      });
  };

  return (
    <Dialog open={open} onOpenChange={setOpen}>
      <DialogTrigger asChild>
        <Button size="icon-sm" className="w-8 h-8" disabled={disabled}>
          <PencilIcon className="text-white" />
        </Button>
      </DialogTrigger>
      <DialogContent aria-describedby={undefined}>
        <DialogHeader>
          <DialogTitle className="heading-2">
            E’lon ma’lumotlarini o’zgartirish
          </DialogTitle>
        </DialogHeader>
        <form className="pt-4 flex flex-col gap-6" onSubmit={handleSubmit(onSubmit)}>
          {/* <div className="flex flex-col gap-2">
            <label
              htmlFor={field?.name}
              className="label-sm-regular font-semibold"
            >
              {field?.label}
            </label>
            <Input id={field?.name} />
          </div> */}
          <div className="flex gap-4">
            <div className="flex-1">
              <Controller
                name="parameter"
                control={control}
                render={({ field }) => <Input placeholder={label} {...field} />}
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
                  <Chip label={item} onClose={() => onClose(index)} />
                </li>
              ))}
            </ul>
          )}
          <div className="flex justify-end gap-3 mt-6">
            <Button
              type="button"
              variant="secondary"
              className="w-max"
              onClick={() => setOpen(false)}
            >
              Bekor qilish
            </Button>
            <Button className="w-max" type="submit">
              {isLoading && <Loader2 className="size-5 animate-spin" />}
              O’zgarishlarni saqlash
            </Button>
          </div>
        </form>
      </DialogContent>
    </Dialog>
  );
};

export default EditButton;
