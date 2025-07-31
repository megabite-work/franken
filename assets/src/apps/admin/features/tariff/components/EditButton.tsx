import React, { useState } from "react";
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from "@/components/ui/dialog";
import Form from "./Form";
import { PencilIcon } from "@/components/Icons";
import Button from "@/components/ui/button";
import { Tariff } from "../types/tariff.types";
import { getFormDialogTitle } from "../utils/form";

type Props = {
  tariff?: Tariff;
  submitUrl: string;
};

const EditButton = ({ tariff, submitUrl }: Props) => {
  const [open, setOpen] = useState(false);
  const [isLoading, setIsLoading] = useState(false);

  return (
    <Dialog open={open} onOpenChange={setOpen}>
      <DialogTrigger asChild>
        <Button variant="secondary" size="icon-sm" className="w-8 h-8">
          <PencilIcon className="size-4 text-primary" />
        </Button>
      </DialogTrigger>
      <DialogContent aria-describedby={undefined}>
        <DialogHeader>
          <DialogTitle>{getFormDialogTitle(tariff?.type).edit}</DialogTitle>
        </DialogHeader>
        <Form
          className="mt-6"
          defaultValues={tariff}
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
                O’zgarishlarni saqlash
              </Button>
            </div>
          }
        />
      </DialogContent>
    </Dialog>
  );
};

export default EditButton;
