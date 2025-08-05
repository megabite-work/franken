import React, { useState } from "react";
import { PencilIcon } from "@/components/Icons";
import Button from "@/components/ui/button";
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from "@/components/ui/dialog";
import Form from "./Form";
import { FormValues, Moderator } from "../types/moderator.types";
import { Loader2Icon } from "lucide-react";

type Props = {
  url: {
    submit: string;
    redirect: string;
  };
  moderator: Moderator;
};

const CreateButton = ({ url, moderator }: Props) => {
  const [open, setOpen] = useState<boolean>(false);

  const defaultValues: FormValues = {
    types: [moderator.type],
    scopes: Object.keys(moderator.scopes),
    full_name: moderator.fullName,
    login: moderator.login,
    is_active: moderator.isActive,
  };

  return (
    <Dialog open={open} onOpenChange={setOpen}>
      <DialogTrigger asChild>
        <Button size="icon-sm" variant="secondary">
          <PencilIcon className="size-4 text-primary" />
        </Button>
      </DialogTrigger>
      <DialogContent aria-describedby={undefined}>
        <DialogHeader>
          <DialogTitle>Moderator ma’lumotlarini o’zgartirish</DialogTitle>
        </DialogHeader>
        <Form
          url={url}
          defaultValues={defaultValues}
          isEdit
          renderFooter={({ isLoading }) => (
            <div className="flex justify-end gap-3 mt-6">
              <Button
                type="button"
                variant="secondary"
                className="w-max"
                onClick={() => setOpen(false)}
              >
                Bekor qilish
              </Button>
              <Button type="submit" className="w-max" disabled={isLoading}>
                {isLoading && <Loader2Icon className="size-5 animate-spin" />}
                O’zgarishlarni saqlash
              </Button>
            </div>
          )}
        />
      </DialogContent>
    </Dialog>
  );
};

export default CreateButton;
