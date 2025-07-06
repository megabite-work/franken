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
import { AttributeViewType } from "../types/real-estate.types";

type Props = {
  url: {
    create: string;
  };
  type: AttributeViewType;
  category_id?: number;
  service_id?: number;
};

const CreateButton = ({ url, type, category_id, service_id }: Props) => {
  const [open, setOpen] = useState<boolean>(false);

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

export default CreateButton;
