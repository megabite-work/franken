import React, { useState } from "react";
import z, { ZodType } from "zod";
import { zodResolver } from "@hookform/resolvers/zod";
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
import { Option } from "@/types";
import { Controller, useForm } from "react-hook-form";
import { RadioGroup, RadioGroupItem } from "@/components/ui/radio-group";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";
import { ModeratorType } from "@/apps/admin/features/moderator/types/moderator.types";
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
  other_message: string;
};

const defaultValues: FormValues = {
  moderator_type: ModeratorType.SERVICE,
  message: "",
  other_message: "",
};

const validationSchema: ZodType<FormValues> = z
  .object({
    moderator_type: z.nativeEnum(ModeratorType),
    message: z.string().min(1, "At least one reason is required"),
    other_message: z.string().max(200, "At most 200 characters are allowed"),
  })
  .superRefine((data, ctx) => {
    if (data.message === "other" && !data.other_message) {
      ctx.addIssue({
        path: ["other_message"],
        code: z.ZodIssueCode.custom,
        message: "Message is required",
      });
    }
  });

const RejectButton = ({ id, url, moderator_type, disabled }: Props) => {
  const [open, setOpen] = useState<boolean>(false);
  const [isLoading, setIsLoading] = useState<boolean>(false);

  const form = useForm<FormValues>({
    defaultValues,
    resolver: zodResolver(validationSchema),
  });
  const {
    control,
    handleSubmit,
    formState: { errors },
    watch,
  } = form;
  const hasOtherMessage = watch("message") === "other";

  const onSubmit = (data: FormValues) => {
    const { message, other_message } = data;
    const body = {
      id: id,
      moderator_type,
      message:
        message === "other"
          ? other_message
          : reasons.find((reason) => reason.value === message)?.label,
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
        <button
          type="button"
          disabled={disabled}
          className="flex items-center gap-2 text-error label-sm-regular cursor-pointer"
        >
          <XIcon className="size-4 text-inherit" /> Rad etish
        </button>
      </DialogTrigger>
      <DialogContent aria-describedby={undefined}>
        <DialogHeader>
          <DialogTitle>Rad etish sababi</DialogTitle>
        </DialogHeader>
        <form
          onSubmit={handleSubmit(onSubmit)}
          className="mt-4 flex flex-col gap-2"
        >
          <>
            <Controller
              name="message"
              control={control}
              render={({ field }) => (
                <RadioGroup
                  value={field.value}
                  onValueChange={field.onChange}
                  className="flex flex-col gap-5"
                >
                  {reasons.map((reason) => (
                    <div
                      key={reason.value}
                      className="flex items-center w-full gap-2"
                    >
                      <RadioGroupItem id={reason.value} value={reason.value} />
                      <Label htmlFor={reason.value}>{reason.label}</Label>
                    </div>
                  ))}
                </RadioGroup>
              )}
            />
            {errors.message && (
              <p className="text-sm text-red-500">{errors.message.message}</p>
            )}
          </>
          {hasOtherMessage && (
            <Controller
              name="other_message"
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
          )}
          <div className="flex justify-end gap-3 mt-14">
            <Button
              type="button"
              variant="secondary"
              className="w-max"
              onClick={() => setOpen(false)}
            >
              Bekor qilish
            </Button>
            <Button type="submit" className="w-max" disabled={isLoading}>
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
    value: "Xizmat qimmatlik qildi",
    label: "Xizmat qimmatlik qildi",
  },
  {
    value: "Muddati kelishilmadi",
    label: "Muddati kelishilmadi",
  },
  {
    value: "Sifati ma’qul kelmadi",
    label: "Sifati ma’qul kelmadi",
  },
  {
    value: "Shartlari ma’qul kelmadi",
    label: "Shartlari ma’qul kelmadi",
  },
  {
    value: "other",
    label: "Boshqa",
  },
];
