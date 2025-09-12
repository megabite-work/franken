import { CheckIcon } from "@/components/Icons";
import Button from "@/components/ui/button";
import React from "react";

const ApproveButton = () => {
  return (
    <Button size="sm">
      <CheckIcon className="size-4 text-inherit" /> Tasdiqlash
    </Button>
  );
};

export default ApproveButton;
