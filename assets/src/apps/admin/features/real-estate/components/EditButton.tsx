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
import { AttributeType } from "../types/real-estate.types";

type Props = {
  url: {
    edit: string;
    redirect: string;
  };
  category_id?: string;
  attribute: AttributeType;
  disabled?: boolean;
};

const EditButton = ({ url, attribute, category_id, disabled }: Props) => {
  const [open, setOpen] = useState(false);

  return (
    <Dialog open={open} onOpenChange={setOpen}>
      <DialogTrigger asChild>
        <Button
          variant="secondary"
          size="icon-sm"
          className="w-8 h-8"
          disabled={disabled}
        >
          <PencilIcon className="size-4 text-primary" />
        </Button>
      </DialogTrigger>
      <DialogContent aria-describedby={undefined}>
        <DialogHeader>
          <DialogTitle>Parametr tarkibini o’zgartirish</DialogTitle>
        </DialogHeader>
        <Form
          url={url}
          close={() => setOpen(false)}
          category_id={category_id}
          attribute={attribute}
        />
      </DialogContent>
    </Dialog>
  );
};

export default EditButton;
