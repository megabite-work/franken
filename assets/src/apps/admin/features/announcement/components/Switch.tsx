import React, { useState } from "react";
import { Switch as SwitchPrimitive } from "@/components/ui/switch";
import apiClient from "@/utils/api";
import { redirectWithParams } from "@/apps/admin/utils/url";
import { showToast } from "@/components/ToastProvider";

type Props = {
  url: {
    submit: string;
    redirect: string;
  };
  toast?: boolean;
  checked?: boolean;
};

const Switch = (props: Props) => {
  const { url, toast = true, checked: initialChecked = false } = props;

  const [checked, setChecked] = useState<boolean>(initialChecked);

  const onChange = (checked: boolean) => {
    setChecked(checked);

    const body = {
      status: checked ? 'active' : 'not_active',
      message: checked ? 'E’lon aktivlashtirildi' : 'E’lon noaktivlashtirildi',
    };

    apiClient
      .patch(url.submit, body)
      .then(() => {
        if (toast) {
          showToast({
            variant: "success",
            message: "Status updated successfully",
          });

          return;
        }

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
