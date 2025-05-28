import { Button } from "@/components/ui/button";
import React from "react";

type Props = {
  fullName: string;
};

export default function (props: Props) {
  return (
    <div>
      <h1>Hello {props.fullName}</h1>
      <Button>Click me</Button>
    </div>
  );
}
