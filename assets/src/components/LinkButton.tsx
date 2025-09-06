import React from "react";
import getIcon, { GetIconProps } from "@/components/Icons";
import Button, { ButtonProps } from "@/components/ui/button";

type Props = {
  href: string;
  label?: string;
  icon?: GetIconProps;
} & ButtonProps;

const LinkButton = ({ href, label, icon, ...props }: Props) => {
  return (
    <Button size="lg" asChild {...props}>
      <a href={href}>
        {getIcon({ ...icon, name: icon?.name ?? "plus" })}
        {label}
      </a>
    </Button>
  );
};

export default LinkButton;
