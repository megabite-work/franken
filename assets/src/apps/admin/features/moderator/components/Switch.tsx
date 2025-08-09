import React, { useState } from "react";
import { Switch as SwitchPrimitive } from "@/components/ui/switch";
import apiClient from "@/utils/api";
import { Moderator, ModeratorUpdateType } from "../types/moderator.types";
import { redirectWithParams } from "@/apps/admin/utils/url";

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

    const body: ModeratorUpdateType = {
      id: moderator.id,
      types: [moderator.type],
      scopes: Object.keys(moderator.scopes),
      full_name: moderator.fullName,
      login: moderator.login,
      is_active: checked,
    };

    apiClient
      .patch(url.submit, body)
      .then(() => {
        redirectWithParams({
          pathname: url.redirect,
          params: {},
        });
      })
      .catch(() => {
        setChecked(!checked);
      });
  };

  return <SwitchPrimitive checked={checked} onCheckedChange={onChange} />;
};

export default Switch;
