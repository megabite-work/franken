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
import { TariffType } from "../types/tariff.types";
import { getFormDialogTitle } from "../utils/form";

type Props = {
  submitUrl: string;
  type: TariffType;
};

const CreateButton = ({ submitUrl, type }: Props) => {
  const [open, setOpen] = useState(false);
  const [isLoading, setIsLoading] = useState(false);

  return (
    <Dialog open={open} onOpenChange={setOpen}>
      <DialogTrigger asChild>
        <Button size="lg" className="rounded-[8px]">
          <PlusIcon className="size-6 text-white" />
          Qo'shish
        </Button>
      </DialogTrigger>
      <DialogContent aria-describedby={undefined}>
        <DialogHeader>
          <DialogTitle>{getFormDialogTitle(type).create}</DialogTitle>
        </DialogHeader>
        <Form
          className="mt-6"
          defaultValues={{
            type,
          }}
          submitUrl={submitUrl}
          setIsLoading={setIsLoading}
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
              <Button type="submit" className="w-max" disabled={isLoading}>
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
