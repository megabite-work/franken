import React, { useState } from "react";
import Button from "@/components/ui/button";
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from "@/components/ui/dialog";
import { Translation } from "@/types";

type Props = {
  title: string;
  btnTitle: string;
  text: Translation;
};

const ViewButton = ({ title, btnTitle, text }: Props) => {
  const [open, setOpen] = useState<boolean>(false);

  return (
    <Dialog open={open} onOpenChange={setOpen}>
      <DialogTrigger asChild>
        <Button size="lg" variant="secondary" className="w-max">
          {btnTitle}
        </Button>
      </DialogTrigger>
      <DialogContent aria-describedby={undefined}>
        <DialogHeader>
          <DialogTitle>{title}</DialogTitle>
        </DialogHeader>
        <DialogDescription>
          <div
            className="text-foreground flex flex-col gap-4 max-h-[450px] overflow-y-auto"
            dangerouslySetInnerHTML={{ __html: text.uz }}
          />
        </DialogDescription>
        <div className="flex justify-end gap-3 mt-14">
          <Button
            type="button"
            variant="secondary"
            className="w-max"
            onClick={() => setOpen(false)}
          >
            Yopish
          </Button>
        </div>
      </DialogContent>
    </Dialog>
  );
};

export default ViewButton;
