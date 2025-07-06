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
import { AttributeViewType } from "../types/real-estate.types";

type Props = {
  url: {
    create: string;
  };
  type: AttributeViewType;
  category_id?: number;
  service_id?: number;
};

const EditButton = ({ url, type, category_id, service_id }: Props) => {
  const [open, setOpen] = useState(false);

  return (
    <Dialog open={open} onOpenChange={setOpen}>
      <DialogTrigger asChild>
        <Button variant="secondary" size="icon-sm" className="w-8 h-8">
          <PencilIcon className="size-4 text-primary" />
        </Button>
      </DialogTrigger>
      <DialogContent aria-describedby={undefined}>
        <DialogHeader>
          <DialogTitle>Parametr tarkibini o’zgartirish</DialogTitle>
        </DialogHeader>
        <Form
          url={url}
          type={type}
          category_id={category_id}
          service_id={service_id}
          close={() => setOpen(false)}
        />
      </DialogContent>
    </Dialog>
  );
};

export default EditButton;
