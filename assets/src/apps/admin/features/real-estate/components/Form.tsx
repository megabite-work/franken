import { Checkbox } from "@/components/ui/checkbox";
import Input from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { RadioGroup, RadioGroupItem } from "@/components/ui/radio-group";
import React from "react";
import { Controller, useFieldArray, useForm } from "react-hook-form";
import { z, ZodType } from "zod";
import { zodResolver } from "@hookform/resolvers/zod";
import { PlusIcon } from "@/components/Icons";
import Button from "@/components/ui/button";
import Chip from "@/apps/admin/components/Chip";

type Props = {
  footer: React.ReactNode;
};

type FormValues = {
  type: "main" | "additional";
  name: string;
  parameter: string;
  parameters: string[];
  other: boolean;
  multiple: boolean;
};

const validationSchema: ZodType<FormValues> = z.object({
  type: z.enum(["main", "additional"]),
  name: z.string().min(1),
  parameter: z.string(),
  parameters: z.array(z.string()).min(1),
  other: z.boolean(),
  multiple: z.boolean(),
});

const Form = ({ footer }: Props) => {
  const form = useForm<FormValues>({
    defaultValues: {
      type: "main",
      name: "",
      parameters: [],
      other: false,
      multiple: false,
    },
    resolver: zodResolver(validationSchema),
  });

  const { control, register, handleSubmit } = form;

  const onSubmit = (data: FormValues) => {
    console.log(data);
  };

  const onAdd = (event: React.MouseEvent<HTMLButtonElement>) => {
    event.preventDefault();

    form.setValue("parameters", [...form.getValues("parameters"), form.getValues("parameter")]);
    form.setValue("parameter", "");
    form.setFocus("parameter");
  };

  const onClose = (index: number) => {
    const current = form.getValues("parameters");
    current.splice(index, 1);
    form.setValue("parameters", current);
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
            onValueChange={field.onChange}
            className="flex gap-6"
          >
            <div className="flex items-center gap-2">
              <RadioGroupItem disabled id="main" value="main" />
              <Label aria-disabled htmlFor="main">
                Asosiy
              </Label>
            </div>
            <div className="flex items-center gap-2">
              <RadioGroupItem disabled id="additional" value="additional" />
              <Label aria-disabled htmlFor="additional">
                Qo'shimcha
              </Label>
            </div>
          </RadioGroup>
        )}
      />
      <Input placeholder="Nomi" {...register("name")} />
      <div className="flex gap-4">
        <div className="flex-1">
          <Input
            placeholder="Parametr turini yozing"
            {...register("parameter")}
          />
        </div>
        <Button size="icon" className="h-12 w-12" onClick={onAdd}>
          <PlusIcon className="size-6 text-white" />
        </Button>
      </div>
      {form.watch("parameters").length > 0 && (
        <ul className="flex flex-wrap gap-2">
          {form.watch("parameters").map((item, index) => (
            <li key={index}>
              <Chip label={item} onClose={() => onClose(index)} />
            </li>
          ))}
        </ul>
      )}
      <div className="flex flex-col gap-2">
        <Controller
          name="other"
          control={control}
          render={({ field }) => (
            <div className="flex items-center gap-3">
              <Checkbox
                id="other"
                checked={field.value}
                onCheckedChange={field.onChange}
              />
              <Label htmlFor="other">"Boshqa" parametri</Label>
            </div>
          )}
        />
        <Controller
          name="multiple"
          control={control}
          render={({ field }) => (
            <div className="flex items-center gap-3">
              <Checkbox
                id="multiple"
                checked={field.value}
                onCheckedChange={field.onChange}
              />
              <Label htmlFor="multiple">Bir vaqtda bir nechta tanlov</Label>
            </div>
          )}
        />
      </div>
      {footer}
    </form>
  );
};

export default Form;
