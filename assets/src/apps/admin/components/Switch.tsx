import React from "react";
import { Switch as SwitchPrimitive } from "@/components/ui/switch";

type Props = {
  checked?: boolean;
};

const Switch = ({ checked }: Props) => {
  return <SwitchPrimitive checked={checked} />;
};

export default Switch;
