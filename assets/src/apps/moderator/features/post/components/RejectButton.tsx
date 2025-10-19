import React, { useState } from "react";
import { Loader2 } from "lucide-react";
import { XIcon } from "@/components/Icons";
import { zodResolver } from "@hookform/resolvers/zod";
import { z, ZodType } from "zod";
import Button from "@/components/ui/button";
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from "@/components/ui/dialog";
import Input from "@/components/ui/input";
import { ModeratorType } from "@/apps/admin/features/moderator/types/moderator.types";
import { Controller, useForm } from "react-hook-form";
import apiClient from "@/utils/api";
import { redirectWithParams } from "@/apps/admin/utils/url";

type Props = {
  id: number;
  moderator_type: ModeratorType;
  url: {
    submit: string;
    redirect?: string;
  };
  disabled?: boolean;
};

type FormValues = {
  moderator_type: ModeratorType;
  message: string;
};

const defaultValues: FormValues = {
  moderator_type: ModeratorType.SERVICE,
  message: "",
};

const validationSchema: ZodType<FormValues> = z.object({
  moderator_type: z.nativeEnum(ModeratorType),
  message: z.string().min(1, "Required"),
});

const RejectButton = ({ id, url, moderator_type, disabled }: Props) => {
  const [open, setOpen] = useState<boolean>(false);
  const [isLoading, setIsLoading] = useState<boolean>(false);

  const form = useForm<FormValues>({
    defaultValues,
    resolver: zodResolver(validationSchema),
  });
  const { control, handleSubmit } = form;

  const onSubmit = (data: FormValues) => {
    const body = {
      id: id,
      moderator_type,
      message: data.message,
    };
    setIsLoading(true);
    apiClient
      .patch(url.submit, body)
      .then(() => {
        if (url.redirect) {
          redirectWithParams({
            pathname: url.redirect,
            params: {},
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
        <Button variant="destructive" size="sm" disabled={disabled}>
          <XIcon className="size-4 text-inherit" /> Rad etish
        </Button>
      </DialogTrigger>
      <DialogContent aria-describedby={undefined}>
        <DialogHeader>
          <DialogTitle>Rad etish sababi</DialogTitle>
        </DialogHeader>
        <form onSubmit={handleSubmit(onSubmit)} className="mt-2">
          <Controller
            name="message"
            control={control}
            render={({ field }) => (
              <Input label="Sababini yozing" floatLabel {...field} />
            )}
          />
          <div className="flex justify-end gap-3 mt-12">
            <Button
              type="button"
              variant="secondary"
              className="w-max"
              onClick={() => setOpen(false)}
            >
              Bekor qilish
            </Button>
            <Button type="submit" className="w-max">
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
