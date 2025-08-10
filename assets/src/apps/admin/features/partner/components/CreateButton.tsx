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
import { AdditionalServiceType } from "../../additional-service/types/additional-service.types";
import { Loader2 } from "lucide-react";
import { PartnerServiceType } from "../types/partner.types";

type Props = {
  url: {
    submit: string;
    redirect: string;
  };
  service_type: PartnerServiceType;
  services: AdditionalServiceType[];
};

const CreateButton = ({ url, services, service_type }: Props) => {
  const [open, setOpen] = useState<boolean>(false);

  return (
    <Dialog open={open} onOpenChange={setOpen}>
      <DialogTrigger asChild>
        <Button size="lg" className="rounded-[8px]">
          <PlusIcon className="size-6 text-white" />
          Yangi hamkor
        </Button>
      </DialogTrigger>
      <DialogContent aria-describedby={undefined}>
        <DialogHeader>
          <DialogTitle>Yangi hamkor</DialogTitle>
        </DialogHeader>
        <Form
          url={url}
          services={services}
          service_type={service_type}
          footer={({ isLoading }) => {
            return (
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
                  {isLoading && <Loader2 className="size-4 animate-spin" />}
                  Tasdiqlash
                </Button>
              </div>
            );
          }}
        />
      </DialogContent>
    </Dialog>
  );
};

export default CreateButton;
