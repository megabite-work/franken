import React, { useState } from "react";
import { Switch as SwitchPrimitive } from "@/components/ui/switch";
import apiClient from "@/utils/api";
import { Moderator } from "../types/moderator.types";

type Props = {
  moderator: Moderator;
  url: {
    submit: string;
    redirect: string;
  };
};

const Switch = ({ moderator, url }: Props) => {
  const [checked, setChecked] = useState<boolean>(moderator.isActive);

  const onChange = (checked: boolean) => {
    setChecked(checked);

    apiClient
      .patch(url.submit, {
        id: moderator.id,
        types: [moderator.type],
        scopes: Object.keys(moderator.scopes),
        full_name: moderator.fullName,
        login: moderator.login,
        password: null,
        password_confirmation: null,
        isActive: checked,
      })
      .then(() => {
        const redirectUrl = new URL(url.redirect, window.location.origin);
        window.location.href = redirectUrl.toString();
      })
      .catch(() => {
        setChecked(!checked);
      });
  };

  return <SwitchPrimitive checked={checked} onCheckedChange={onChange} />;
};

export default Switch;
