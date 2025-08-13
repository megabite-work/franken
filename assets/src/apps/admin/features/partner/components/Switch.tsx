import React, { useState } from "react";
import { Switch as SwitchPrimitive } from "@/components/ui/switch";
import apiClient from "@/utils/api";
import { redirectWithParams } from "@/apps/admin/utils/url";
import { PartnerType, PartnerUpdateType } from "../types/partner.types";
import { showToast } from "@/apps/admin/components/ToastProvider";

type Props = {
  partner?: PartnerType;
  url: {
    submit: string;
    redirect: string;
  };
  toast?: boolean;
};

const Switch = ({ partner, url, toast = true }: Props) => {
  const [checked, setChecked] = useState<boolean>(partner?.isActive ?? false);

  const onChange = (checked: boolean) => {
    setChecked(checked);

    const body: PartnerUpdateType = {
      id: partner?.id,
      full_name: partner?.fullName ?? "",
      services: partner?.services.map((service) => service.id) ?? [],
      login: partner?.login,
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

  return <SwitchPrimitive checked={checked} onCheckedChange={onChange} />;
};

export default Switch;
