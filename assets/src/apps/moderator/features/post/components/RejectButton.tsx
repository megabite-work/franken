import React, { useState } from "react";
import { Loader2 } from "lucide-react";
import { XIcon } from "@/components/Icons";
import Button from "@/components/ui/button";
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from "@/components/ui/dialog";
import Input from "@/components/ui/input";

const RejectButton = () => {
  const [open, setOpen] = useState<boolean>(false);
  const [isLoading, setIsLoading] = useState<boolean>(false);

  return (
    <Dialog open={open} onOpenChange={setOpen}>
      <DialogTrigger asChild>
        <Button variant="destructive" size="sm">
          <XIcon className="size-4 text-inherit" /> Rad etish
        </Button>
      </DialogTrigger>
      <DialogContent aria-describedby={undefined}>
        <DialogHeader>
          <DialogTitle>Rad etish sababi</DialogTitle>
        </DialogHeader>
        <form className="mt-2">
          <Input label="Sababini yozing" floatLabel />
          <div className="flex justify-end gap-3 mt-12">
            <Button
              type="button"
              variant="secondary"
              className="w-max"
              onClick={() => setOpen(false)}
            >
              Bekor qilish
            </Button>
            <Button className="w-max">
              {isLoading && <Loader2 className="size-5 animate-spin" />}
              Tasdiqlash
            </Button>
          </div>
        </form>
      </DialogContent>
    </Dialog>
  );
};

export default RejectButton;
