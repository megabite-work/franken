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
import { ModeratorType } from "../types/moderator.types";
import { Loader2Icon } from "lucide-react";

type Props = {
  url: {
    submit: string;
    redirect: string;
  };
  type: ModeratorType;
};

const CreateButton = ({ url, type }: Props) => {
  const [open, setOpen] = useState<boolean>(false);

  return (
    <Dialog open={open} onOpenChange={setOpen}>
      <DialogTrigger asChild>
        <Button size="lg" className="rounded-[8px]">
          <PlusIcon className="size-6 text-white" />
          Yangi moderator
        </Button>
      </DialogTrigger>
      <DialogContent aria-describedby={undefined}>
        <DialogHeader>
          <DialogTitle>Yangi moderator</DialogTitle>
        </DialogHeader>
        <Form
          url={url}
          defaultValues={{
            types: [type],
          }}
          renderFooter={({ isLoading }) => (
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
                {isLoading && <Loader2Icon className="size-5 animate-spin" />}
                Tasdiqlash
              </Button>
            </div>
          )}
        />
      </DialogContent>
    </Dialog>
  );
};

export default CreateButton;
