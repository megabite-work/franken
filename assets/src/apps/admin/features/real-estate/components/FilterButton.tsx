import React, { useState } from "react";
import { ANNOUNCEMENT_TYPES } from "@/apps/admin/constants/options";
import { SelectField } from "@/components/ui/select";
import { Node } from "@/apps/admin/types/node";
import { getParamsFromUrl, redirectWithParams } from "@/apps/admin/utils/url";

type Props = {
  types: Node[];
};

const FilterButton = ({ types }: Props) => {
  const params = getParamsFromUrl(["category_ids", "service_id"]);

  const [values, setValues] = useState<{
    category_id: string;
    service_id: string;
  }>({
    category_id: "",
    service_id: "",
    ...params,
  });

  const onSelectCategory = (value: string) => {
    setValues({ ...values, category_id: value });

    redirectWithParams({
      params: {
        ...values,
        category_ids: value,
      },
    });
  };

  const onSelectType = (value: string) => {
    setValues({ ...values, service_id: value });

    redirectWithParams({
      params: {
        ...values,
        service_id: value,
      },
    });
  };

  return (
    <div className="flex gap-4">
      <div className="w-[320px]">
        <SelectField
          placeholder="Mulk kategoriyasi"
          options={types.map((type) => ({
            label: type.title.uz,
            value: type.id.toString(),
          }))}
          value={values.category_id}
          onValueChange={onSelectCategory}
        />
      </div>
      <div className="w-[240px]">
        <SelectField
          placeholder="E’lon turi"
          options={ANNOUNCEMENT_TYPES}
          value={values.service_id}
          onValueChange={onSelectType}
        />
      </div>
    </div>
  );
};

export default FilterButton;
