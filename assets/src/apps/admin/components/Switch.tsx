import React, { useState } from "react";
import { Switch as SwitchPrimitive } from "@/components/ui/switch";

type Props = {
  checked?: boolean;
};

const Switch = ({ checked }: Props) => {
  const [isChecked, setIsChecked] = useState(checked);

  return <SwitchPrimitive checked={isChecked} onCheckedChange={setIsChecked} />;
};

export default Switch;
