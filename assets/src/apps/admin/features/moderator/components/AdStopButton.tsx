import React from "react";
import Button from "@/components/ui/button";
import { SnowFlakeIcon } from "@/components/Icons";

const AdStopButton = () => {
  return (
    <Button variant="secondary" size="lg">
      To'xtatish
      <SnowFlakeIcon className="size-6 text-primary" />
    </Button>
  );
};

export default AdStopButton;
