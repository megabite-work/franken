import React, { useState } from "react";
import { Switch as SwitchPrimitive } from "@/components/ui/switch";
import apiClient from "@/utils/api";
import {
  AdditionalServiceType,
  AdditionalServiceUpdateType,
} from "../types/additional-service.types";
import { redirectWithParams } from "@/apps/admin/utils/url";

type Props = {
  service: AdditionalServiceType;
  url: {
    submit: string;
    redirect: string;
  };
};

const Switch = ({ service, url }: Props) => {
  const [checked, setChecked] = useState<boolean>(service.isActive);

  const onChange = (checked: boolean) => {
    setChecked(checked);

    const body: AdditionalServiceUpdateType = {
      type: service.type,
      announcement_type: service.announcementType,
      title: service.title,
      description: service.description,
      image: service.image,
      price: `${service.price}`,
      sort: service.sort,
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
