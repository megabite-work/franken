import { PlusIcon } from "@/components/Icons";
import Button from "@/components/ui/button";
import React from "react";

type Props = {
  href: string;
  label: string;
};

const CreateButtonLink = ({ href, label }: Props) => {
  return (
    <Button size="lg" asChild>
      <a href={href}>
        <PlusIcon className="size-4 text-primary" />
        {label}
      </a>
    </Button>
  );
};

export default CreateButtonLink;
