import React, { useState } from "react";
import { TrashIcon } from "@/components/Icons";
import Button from "@/components/ui/button";
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from "@/components/ui/dialog";
import apiClient from "@/utils/api";
import { Loader2 } from "lucide-react";
import { redirectWithParams } from "../apps/admin/utils/url";

type Props = {
  url: {
    submit: string;
    redirect: string;
  };
  disabled?: boolean;
};

const DeleteButton = ({ url, disabled }: Props) => {
  const [open, setOpen] = useState<boolean>(false);
  const [isLoading, setIsLoading] = useState<boolean>(false);

  const handleDelete = () => {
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
        <Button
          variant="destructive"
          size="icon-sm"
          className="w-8 h-8"
          disabled={disabled}
        >
          <TrashIcon />
        </Button>
      </DialogTrigger>
      <DialogContent>
        <DialogHeader>
          <DialogTitle>Haqiqatdan o’chirmoqchimisiz?</DialogTitle>
        </DialogHeader>
        <DialogDescription>Buni orqaga qaytarib bo’lmaydi.</DialogDescription>
        <div className="flex justify-end gap-3 mt-6">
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
            Tasdiqlash
          </Button>
        </div>
      </DialogContent>
    </Dialog>
  );
};

export default DeleteButton;
