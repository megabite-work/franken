import React, { useState } from "react";
import { Switch as SwitchPrimitive } from "@/components/ui/switch";
import apiClient from "@/utils/api";
import { redirectWithParams } from "../utils/url";

type Props = {
  data?: { [key: string]: any };
  fields?: string[];
  url: {
    submit: string;
    redirect: string;
  };
};

const Switch = ({ data, url, fields }: Props) => {
  const [listKey, submitKey] = fields ?? [];

  const [checked, setChecked] = useState<boolean>(data?.[listKey] ?? false);

  const onChange = (checked: boolean) => {
    setChecked(checked);

    apiClient
      .patch(url.submit, {
        ...data,
        [submitKey]: checked,
      })
      .then(() => {
        redirectWithParams({
          params: {},
          pathname: url.redirect,
        });
      })
      .catch(() => {
        setChecked(!checked);
      });
  };

  return <SwitchPrimitive checked={checked} onCheckedChange={onChange} />;
};

export default Switch;
