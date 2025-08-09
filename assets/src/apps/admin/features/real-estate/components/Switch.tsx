import React, { useState } from "react";
import { Switch as SwitchPrimitive } from "@/components/ui/switch";
import apiClient from "@/utils/api";
import { redirectWithParams } from "@/apps/admin/utils/url";
import {
  AttributeType,
  AttributeUpdateType,
  AttributeViewType,
} from "../types/real-estate.types";
import { getDefaultValues } from "../utils/form";

type Props = {
  attribute: AttributeType;
  url: {
    submit: string;
    redirect: string;
  };
  view_type?: AttributeViewType;
  category_id?: string;
  deal_type?: string;
};

const Switch = ({
  attribute,
  url,
  view_type,
  category_id,
  deal_type,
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
