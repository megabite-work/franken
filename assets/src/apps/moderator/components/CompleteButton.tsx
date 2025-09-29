import React, { useState } from "react";
import { z } from "zod";
import { zodResolver } from "@hookform/resolvers/zod";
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
import { Controller, useForm } from "react-hook-form";
import { SelectField } from "@/components/ui/select";
import PriceField from "@/components/PriceField";
import NumericField from "@/components/NumericField";
import { PartnerType } from "@/apps/admin/features/partner/types/partner.types";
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
  partners: PartnerType[];
};

type FormValues = {
  id: number;
  moderator_type: ModeratorType;
  partner_id: string;
  price: number;
  commission: number;
};

const validationSchema = z.object({
  id: z.number(),
  moderator_type: z.nativeEnum(ModeratorType),
  partner_id: z.string().min(1),
  price: z.number().positive(),
  commission: z.number().positive(),
});

const CompleteButton = ({
  id,
  moderator_type,
  url,
  disabled,
  partners = [],
}: Props) => {
  const [open, setOpen] = useState<boolean>(false);
  const [isLoading, setIsLoading] = useState<boolean>(false);

  const form = useForm<FormValues>({
    defaultValues: {
      id,
      moderator_type,
      partner_id: "",
      price: 0,
      commission: 0,
    },
    resolver: zodResolver(validationSchema),
  });
  const {
    control,
    handleSubmit,
    formState: { errors },
  } = form;

  const onSubmit = (data: FormValues) => {
    const body = {
      ...data,
      partner_id: Number(data.partner_id),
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
          className="flex items-center gap-2 text-success label-sm-regular cursor-pointer"
        >
          <CheckIcon className="size-4 text-inherit" /> Tasdiqlash
        </button>
      </DialogTrigger>
      <DialogContent aria-describedby={undefined}>
        <DialogHeader>
          <DialogTitle>Arizani yakunlash</DialogTitle>
        </DialogHeader>
        <form
          onSubmit={handleSubmit(onSubmit)}
          className="mt-4 flex flex-col gap-2"
        >
          <Controller
            name="partner_id"
            control={control}
            render={({ field }) => (
              <SelectField
                placeholder="Hamkorni tanlang"
                options={partners.map((partner) => ({
                  label: partner.fullName,
                  value: partner.id.toString(),
                }))}
                value={field.value}
                onValueChange={field.onChange}
                error={!!errors.partner_id}
              />
            )}
          />
          <Controller
            name="price"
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
            name="commission"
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

export default CompleteButton;
