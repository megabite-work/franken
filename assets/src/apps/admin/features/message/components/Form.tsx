import React, { useState } from "react";
import { Loader2Icon } from "lucide-react";
import RichTextEditor from "@/apps/admin/components/RichTextEditor";
import UploadFile from "@/apps/admin/components/UploadFile";
import Button from "@/components/ui/button";
import Input from "@/components/ui/input";
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
} from "@/components/ui/dialog";
import { FormValues, Message } from "../types/message.types";
import { Controller, useForm } from "react-hook-form";
import { zodResolver } from "@hookform/resolvers/zod";
import { cn } from "@/lib/utils";
import { validationSchema } from "../utils/form";
import apiClient from "@/utils/api";

type Props = {
  url: {
    submit: string;
    redirect: string;
    upload?: string;
  };
  message?: Message;
};

const Form = ({ url, message }: Props) => {
  const [isConfirmed, setConfirm] = useState<boolean>(false);
  const [isLoading, setIsLoading] = useState<boolean>(false);

  const {
    control,
    handleSubmit,
    getValues,
    formState: { errors },
  } = useForm<FormValues>({
    defaultValues: {
      title: message?.title ?? "",
      image: message?.image ?? "",
      body: message?.body ?? "",
      is_published: message?.isPublished ?? false,
    },
    resolver: zodResolver(validationSchema),
  });

  const onMutate = (data: FormValues) => {
    const body = {
      ...message,
      ...data,
    };

    setIsLoading(true);
    apiClient({
      method: message ? "PATCH" : "POST",
      url: url.submit,
      data: body,
    })
      .then(() => {
        window.location.href = url.redirect;
      })
      .catch(() => {})
      .finally(() => {
        setIsLoading(false);
      });
  };

  const onSubmit = (data: FormValues) => {
    setConfirm(true);
  };

  return (
    <form onSubmit={handleSubmit(onSubmit)}>
      <div className="max-w-[374px] flex flex-col gap-4">
        <Controller
          control={control}
          name="title"
          render={({ field }) => <Input placeholder="Sarlavha" {...field} />}
        />
      </div>
      <h3 className="heading-3 mb-4 mt-8">Rasmi</h3>
      <div>
        <Controller
          name="image"
          control={control}
          render={({ field }) => (
            <UploadFile
              initialUploadedFile={field.value}
              onUploadedFileChange={field.onChange}
            />
          )}
        />
        {errors.image && (
          <p className="text-xs text-red-800 mt-[2px]">Upload file</p>
        )}
      </div>
      <h3 className="heading-3 mb-4 mt-8">Xabar matni</h3>
      <Controller
        name="body"
        control={control}
        render={({ field }) => (
          <RichTextEditor
            {...field}
            classes={{
              container: cn({
                "border-[2px] border-primary ring-[4px] ring-primary/30":
                  !!errors.body,
              }),
            }}
          />
        )}
      />
      <div className="flex gap-4 mt-8">
        <Button type="submit" className="w-max">
          Jo'natish
        </Button>
        <Button className="w-max" variant="secondary" asChild>
          <a href="javascript:history.back()">Bekor qilish</a>
        </Button>
      </div>
      <Dialog open={isConfirmed} onOpenChange={setConfirm}>
        <DialogContent aria-describedby={undefined}>
          <DialogHeader>
            <DialogTitle>Xabarni jo’natmoqchimisiz?</DialogTitle>
          </DialogHeader>
          <div className="flex items-center justify-end gap-4 mt-10">
            <Button
              type="button"
              variant="secondary"
              size="lg"
              className="w-max"
              onClick={() => setConfirm(false)}
            >
              Bekor qilish
            </Button>
            <Button
              type="button"
              size="lg"
              className="w-max"
              disabled={isLoading}
              onClick={() => onMutate(getValues())}
            >
              {isLoading && <Loader2Icon className="size-5 animate-spin" />}
              Tasdiqlash
            </Button>
          </div>
        </DialogContent>
      </Dialog>
    </form>
  );
};

export default Form;
