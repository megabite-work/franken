import { PencilIcon } from "@/components/Icons";
import Button from "@/components/ui/button";
import React from "react";

type Props = {
  href: string;
};

const EditButtonLink = ({ href }: Props) => {
  return (
    <Button variant="secondary" size="icon" className="w-8 h-8" asChild>
      <a href={href}>
        <PencilIcon className="size-4 text-primary" />
      </a>
    </Button>
  );
};

export default EditButtonLink;
