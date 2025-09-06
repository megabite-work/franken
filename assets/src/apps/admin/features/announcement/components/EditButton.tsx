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
import { PencilIcon } from "@/components/Icons";
import Input from "@/components/ui/input";
import { AnnouncementViewType } from "../types/announcement.types";

type Props = {
  url: {
    submit: string;
    redirect: string;
  };
  input: {
    name: string;
    label: string;
  };
  announcement: AnnouncementViewType;
  disabled?: boolean;
};

const EditButton = ({ url, input, announcement, disabled }: Props) => {
  const [open, setOpen] = useState<boolean>(false);
  const [isLoading, setIsLoading] = useState<boolean>(false);

  const handleDelete = () => {
    setIsLoading(true);
    apiClient
      .put(url.submit)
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
        <form className="pt-4">
          <div className="flex flex-col gap-2">
            <label
              htmlFor={input.name}
              className="label-sm-regular font-semibold"
            >
              {input.label}
            </label>
            <Input id={input.name} />
          </div>
          <div className="flex justify-end gap-3 mt-12">
            <Button
              type="button"
              variant="secondary"
              className="w-max"
              onClick={() => setOpen(false)}
            >
              Bekor qilish
            </Button>
            <Button className="w-max" onClick={handleDelete}>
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
