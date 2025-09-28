import { ModeratorType } from "@/apps/admin/features/moderator/types/moderator.types";
import { CheckIcon } from "@/components/Icons";
import Button from "@/components/ui/button";
import React from "react";

type Props = {
  id: number;
  moderator_type: ModeratorType;
  url: {
    submit: string;
    redirect?: string;
  };
  disabled?: boolean;
};

const ApproveButton = () => {
  return (
    <Button size="sm">
      <CheckIcon className="size-4 text-inherit" /> Tasdiqlash
    </Button>
  );
};

export default ApproveButton;
