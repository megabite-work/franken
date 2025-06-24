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

type Props = {
  submitUrl: string;
};

const CreateButton = ({ submitUrl }: Props) => {
  const [open, setOpen] = useState<boolean>(false);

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
          footer={
            <div className="flex justify-end gap-3 mt-6">
              <Button
                type="button"
                variant="secondary"
                className="w-max"
                onClick={() => setOpen(false)}
              >
                Bekor qilish
              </Button>
              <Button type="submit" className="w-max">
                O’zgarishlarni saqlash
              </Button>
            </div>
          }
        />
      </DialogContent>
    </Dialog>
  );
};

export default CreateButton;
