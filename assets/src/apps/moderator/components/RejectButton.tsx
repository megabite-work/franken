import React, { useState } from "react";
import { XIcon } from "@/components/Icons";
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
import { RadioGroup, RadioGroupItem } from "@/components/ui/radio-group";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";

type Props = {
  url: {
    submit: string;
    redirect: string;
  };
  disabled?: boolean;
};

const RejectButton = ({ url, disabled }: Props) => {
  const [open, setOpen] = useState<boolean>(false);
  const [isLoading, setIsLoading] = useState<boolean>(false);

  const form = useForm();
  const { control } = form;

  const handleReject = () => {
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
        <button className="flex items-center gap-2 text-error label-sm-regular cursor-pointer">
          <XIcon className="size-4 text-inherit" /> Rad etish
        </button>
      </DialogTrigger>
      <DialogContent aria-describedby={undefined}>
        <DialogHeader>
          <DialogTitle>Rad etish sababi</DialogTitle>
        </DialogHeader>
        <form className="mt-4 flex flex-col gap-2">
          <Controller
            name="types.0"
            control={control}
            render={({ field }) => (
              <RadioGroup
                value={field.value}
                onValueChange={(e) => {}}
                className="flex flex-col gap-5"
              >
                {reasons.map((item) => (
                  <div className="flex items-center w-full gap-2">
                    <RadioGroupItem id={item.value} value={item.value} />
                    <Label htmlFor={item.value}>{item.label}</Label>
                  </div>
                ))}
              </RadioGroup>
            )}
          />
          <Controller
            name="types.0"
            control={control}
            render={({ field }) => (
              <Textarea
                placeholder="Sababini yozing (200 simvolgacha)"
                maxLength={200}
                className="h-25"
                {...field}
              />
            )}
          />
          <div className="flex justify-end gap-3 mt-14">
            <Button
              type="button"
              variant="secondary"
              className="w-max"
              onClick={() => setOpen(false)}
            >
              Bekor qilish
            </Button>
            <Button className="w-max" onClick={handleReject}>
              {isLoading && <Loader2 className="size-5 animate-spin" />}
              Tasdiqlash
            </Button>
          </div>
        </form>
      </DialogContent>
    </Dialog>
  );
};

export default RejectButton;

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
