import React, { useState } from "react";
import { CheckIcon } from "@/components/Icons";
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
import { Option } from "@/types";
import { Controller, useForm } from "react-hook-form";
import { SelectField } from "@/components/ui/select";
import PriceField from "@/components/PriceField";
import NumericField from "@/components/NumericField";

type Props = {
  url: {
    submit: string;
    redirect: string;
  };
  disabled?: boolean;
};

const CompleteButton = ({ url, disabled }: Props) => {
  const [open, setOpen] = useState<boolean>(false);
  const [isLoading, setIsLoading] = useState<boolean>(false);

  const form = useForm();
  const { control } = form;

  const handleComplete = () => {
    setIsLoading(true);
    apiClient
      .delete(url.submit)
      .then(() => {
        redirectWithParams({
          params: {},
          pathname: url.redirect,
        });
      })
      .catch(() => {})
      .finally(() => {
        setIsLoading(false);
      });
  };

  return (
    <Dialog open={open} onOpenChange={setOpen}>
      <DialogTrigger asChild>
        <button className="flex items-center gap-2 text-success label-sm-regular cursor-pointer">
          <CheckIcon className="size-4 text-inherit" /> Tasdiqlash
        </button>
      </DialogTrigger>
      <DialogContent aria-describedby={undefined}>
        <DialogHeader>
          <DialogTitle>Arizani yakunlash</DialogTitle>
        </DialogHeader>
        <form className="mt-4 flex flex-col gap-2">
          <Controller
            name="types.0"
            control={control}
            render={({ field }) => (
              <SelectField
                placeholder="Hamkorni tanlang"
                options={reasons}
                value={field.value}
                onValueChange={field.onChange}
              />
            )}
          />
          <Controller
            name="types.0"
            control={control}
            render={({ field }) => (
              <PriceField
                label="Narxi"
                floatLabel
                suffix=" so'm"
                {...field}
                onChange={() => {}}
                onValueChange={({ floatValue }) =>
                  field.onChange(Number(floatValue))
                }
              />
            )}
          />
          <Controller
            name="types.1"
            control={control}
            render={({ field }) => (
              <NumericField
                label="Mulkiy komissiyasi"
                floatLabel
                suffix=" %"
                {...field}
                onChange={() => {}}
                onValueChange={(value) => field.onChange(value.floatValue)}
              />
            )}
          />
          <div className="flex justify-end gap-3 mt-8">
            <Button
              type="button"
              variant="secondary"
              className="w-max"
              onClick={() => setOpen(false)}
            >
              Bekor qilish
            </Button>
            <Button className="w-max" onClick={handleComplete}>
              {isLoading && <Loader2 className="size-5 animate-spin" />}
              Tasdiqlash
            </Button>
          </div>
        </form>
      </DialogContent>
    </Dialog>
  );
};

export default CompleteButton;

const reasons: Option[] = [
  {
    value: "reason_1",
    label: "Xizmat qimmatlik qildi",
  },
  {
    value: "reason_2",
    label: "Muddati kelishilmadi",
  },
  {
    value: "reason_3",
    label: "Sifati ma’qul kelmadi",
  },
  {
    value: "reason_4",
    label: "Shartlari ma’qul kelmadi",
  },
  {
    value: "other",
    label: "Boshqa",
  },
];
