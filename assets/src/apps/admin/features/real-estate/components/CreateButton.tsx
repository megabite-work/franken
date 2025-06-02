import { PlusIcon } from "@/components/Icons";
import Button from "@/components/ui/button";
import React from "react";

type Props = {
  submitUrl: string;
  type: "information" | "location" | "price";
};

const CreateButton = ({ submitUrl, type }: Props) => {
  return (
    <Button size="lg" className="rounded-[8px]">
      <PlusIcon className="size-6 text-white" />
      Yangi parametr qo’shish
    </Button>
  );
};

export default CreateButton;
