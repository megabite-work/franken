import { CloseIcon, PauseIcon } from "@/components/Icons";
import React from "react";

type Props = {
  label: string;
  onClose: () => void;
};

const Chip = ({ label, onClose }: Props) => {
  return (
    <div className="px-4 py-2 w-max font-medium rounded-full bg-primary-foreground text-primary text-base leading-none flex items-center gap-2">
      <span>
        <PauseIcon className="size-4 text-primary" />
      </span>
      {label}
      <span className="cursor-pointer" onClick={onClose}>
        <CloseIcon className="size-4 text-primary" />
      </span>
    </div>
  );
};

export default Chip;
