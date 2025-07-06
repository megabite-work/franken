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
import { toast } from "sonner";
import apiClient from "@/utils/api";

type Props = {
  url: string;
  redirectUrl?: string;
};

const DeleteButton = ({ url, redirectUrl }: Props) => {
  const [open, setOpen] = useState<boolean>(false);

  const handleDelete = () => {
    toast.promise(apiClient.delete(url), {
      loading: "O'chirilmoqda...",
      success: () => {
        if (redirectUrl) {
          window.location.href = redirectUrl ?? window.location.pathname;
        }

        return "O'chirildi";
      },
      error: (error) => {
        console.log(error);
        return "Xatolik yuz berdi";
      },
    });
  };

  return (
    <Dialog open={open} onOpenChange={setOpen}>
      <DialogTrigger asChild>
        <Button variant="destructive" size="icon-sm" className="w-8 h-8">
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
            Tasdiqlash
          </Button>
        </div>
      </DialogContent>
    </Dialog>
  );
};

export default DeleteButton;
