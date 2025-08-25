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
import { Attribute } from "../types/real-estate.types";
import { Option } from "@/types";

type Props = {
  url: {
    edit: string;
    redirect: string;
  };
  attribute: Attribute;
  input_types: Option[];
  disabled?: boolean;
};

const EditButton = ({ url, attribute, input_types, disabled }: Props) => {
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
          attribute={attribute}
          input_types={input_types}
        />
      </DialogContent>
    </Dialog>
  );
};

export default EditButton;
