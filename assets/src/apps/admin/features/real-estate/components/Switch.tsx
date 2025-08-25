import React, { useState } from "react";
import { Switch as SwitchPrimitive } from "@/components/ui/switch";
import apiClient from "@/utils/api";
import { Attribute, AttributeUpdatePayload } from "../types/real-estate.types";
import { getDefaultValues } from "../utils/form";
import { showToast } from "@/apps/admin/components/ToastProvider";
import { redirectWithParams } from "@/apps/admin/utils/url";

type Props = {
  attribute: Attribute;
  url: {
    submit: string;
    redirect: string;
  };
  toast?: boolean;
  disabled?: boolean;
};

const Switch = ({ attribute, url, toast = true, disabled = false }: Props) => {
  const [checked, setChecked] = useState<boolean>(attribute.isActive);

  const onChange = (checked: boolean) => {
    setChecked(checked);

    const body: AttributeUpdatePayload = {
      ...getDefaultValues({
        attribute,
      }),
      is_active: checked,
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

  return (
    <SwitchPrimitive
      checked={checked}
      onCheckedChange={onChange}
      disabled={disabled}
    />
  );
};

export default Switch;
