import { TrashIcon } from "@/components/Icons";
import Button from "@/components/ui/button";
import React from "react";

const DeleteButton = () => {
  return (
    <Button variant="destructive" size="icon-sm" className="w-8 h-8">
      <TrashIcon />
    </Button>
  );
};

export default DeleteButton;
