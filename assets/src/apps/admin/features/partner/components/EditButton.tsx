import React, { useState } from "react";
import { PencilIcon } from "@/components/Icons";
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
import { PartnerServiceType, PartnerType } from "../types/partner.types";

type Props = {
  url: {
    submit: string;
    redirect: string;
  };
  services: AdditionalServiceType[];
  service_type: PartnerServiceType;
  partner: PartnerType;
};

const EditButton = ({ url, services, partner, service_type }: Props) => {
  const [open, setOpen] = useState<boolean>(false);

  return (
    <Dialog open={open} onOpenChange={setOpen}>
      <DialogTrigger asChild>
        <Button size="icon-sm" variant="secondary">
          <PencilIcon className="size-4 text-primary" />
        </Button>
      </DialogTrigger>
      <DialogContent aria-describedby={undefined}>
        <DialogHeader>
          <DialogTitle>Hamkor ma’lumotlarini o’zgartirish</DialogTitle>
        </DialogHeader>
        <Form
          url={url}
          services={services}
          partner={partner}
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
                  O’zgarishlarni saqlash
                </Button>
              </div>
            );
          }}
        />
      </DialogContent>
    </Dialog>
  );
};

export default EditButton;
