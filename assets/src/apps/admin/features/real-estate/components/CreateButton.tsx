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
    redirect: string;
  };
  view_type: AttributeViewType;
  category_id: string;
  deal_type?: string;
};

const CreateButton = ({ url, view_type, category_id, deal_type }: Props) => {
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
          view_type={view_type}
          category_id={category_id}
          deal_type={deal_type}
          close={() => setOpen(false)}
        />
      </DialogContent>
    </Dialog>
  );
};

export default CreateButton;
