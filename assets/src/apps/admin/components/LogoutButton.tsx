import React, { useState } from "react";
import Button from "@/components/ui/button";
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from "@/components/ui/dialog";

const LogoutButton = () => {
  const [open, setOpen] = useState<boolean>(false);

  const onLogout = () => {
    setOpen(false);
    window.location.href = "/logout";
  };

  return (
    <Dialog open={open} onOpenChange={setOpen}>
      <DialogTrigger asChild>
        <Button size="lg" variant="secondary" className="w-max">
          Chiqish
        </Button>
      </DialogTrigger>
      <DialogContent aria-describedby={undefined}>
        <DialogHeader>
          <DialogTitle>Tizimdan chiqmoqchimiz?</DialogTitle>
        </DialogHeader>
        <div className="flex justify-end gap-3 mt-6">
          <Button
            type="button"
            variant="secondary"
            className="w-max"
            onClick={() => setOpen(false)}
          >
            Bekor qilish
          </Button>
          <Button className="w-max" onClick={onLogout}>
            Ha, chiqaman
          </Button>
        </div>
      </DialogContent>
    </Dialog>
  );
};

export default LogoutButton;
