import React, { useState } from "react";
import { Switch as SwitchPrimitive } from "@/components/ui/switch";
import apiClient from "@/utils/api";
import {
  AttributeType,
  AttributeUpdateType,
  AttributeViewType,
} from "../types/real-estate.types";
import { getDefaultValues } from "../utils/form";
import { showToast } from "@/apps/admin/components/ToastProvider";
import { redirectWithParams } from "@/apps/admin/utils/url";

type Props = {
  attribute: AttributeType;
  url: {
    submit: string;
    redirect: string;
  };
  view_type?: AttributeViewType;
  category_id?: string;
  deal_type?: string;
  toast?: boolean;
  disabled?: boolean;
};

const Switch = ({
  attribute,
  url,
  view_type,
  category_id,
  deal_type,
  toast = true,
  disabled = false,
}: Props) => {
  const [checked, setChecked] = useState<boolean>(attribute.isActive);

  const onChange = (checked: boolean) => {
    setChecked(checked);

    const body: AttributeUpdateType = {
      ...getDefaultValues({
        view_type,
        category_id,
        deal_type: deal_type ?? "sale",
        attribute,
      }),
      is_active: checked,
    };

    apiClient
      .patch(url.submit, { ...body, category_id: Number(body.category_id) })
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
