import React, { useState } from "react";
import { PlusIcon } from "@/components/Icons";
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
  type: "information" | "location" | "price";
};

const CreateButton = ({ submitUrl, type }: Props) => {
  const [open, setOpen] = useState(false);

  return (
    <Dialog open={open} onOpenChange={setOpen}>
      <DialogTrigger asChild>
        <Button size="lg" className="rounded-[8px]">
          <PlusIcon className="size-6 text-white" />
          Yangi parametr qo’shish
        </Button>
      </DialogTrigger>
      <DialogContent aria-describedby={undefined}>
        <DialogHeader>
          <DialogTitle>Yangi parametr qo’shish</DialogTitle>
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
                Tasdiqlash
              </Button>
            </div>
          }
        />
      </DialogContent>
    </Dialog>
  );
};

export default CreateButton;
