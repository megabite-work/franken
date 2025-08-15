import React, { useState } from "react";
import { DateRange } from "react-day-picker";
import { Controller, useForm } from "react-hook-form";
import { format } from "date-fns";
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import Button from "@/components/ui/button";
import { FilterIcon } from "@/components/Icons";
import { SelectField } from "@/components/ui/select";
import { MultiSelectField } from "@/apps/admin/components/MultiSelectField";
import {
  ANNOUNCEMENT_TYPES,
  PROPERTY_TYPES,
  STATUS_TYPES,
} from "@/apps/admin/constants/options";
import RangeDatePickerField from "@/apps/admin/components/RangeDatepickerField";
import { getParamsFromUrl, redirectWithParams } from "@/apps/admin/utils/url";
import { Node } from "@/apps/admin/types/node";
import { DealType } from "@/apps/admin/types/deal-type";
import { Category } from "@/apps/admin/types/category";

type FormValues = {
  date?: DateRange;
  status?: string;
  type?: string;
  categoryIds?: string[];
  deal_type?: string;
  regions?: Array<string | number>;
  districts?: Array<string | number>;
};

type Props = {
  locations: Node[];
  categories: Category[];
  types: DealType[];
  url: {
    redirect: string;
  };
};

const FilterButton = ({ locations, categories, types, url }: Props) => {
  const [open, setOpen] = useState(false);

  const params = getParamsFromUrl([
    "type",
    "status",
    "categoryIds",
    "deal_type",
    "regions",
    "districts",
    "from",
    "to",
  ]);

  const defaultValues: FormValues = {
    ...params,
    date: {
      from: params.from ? new Date(params.from as string) : undefined,
      to: params.to ? new Date(params.to as string) : undefined,
    },
    regions:
      locations
        ?.filter((item) => item.title.uz === params.regions?.[0])
        .map((item) => Number(item.id)) ?? [],
    districts:
      locations
        ?.find((item) => item.title.uz === params.regions?.[0])
        ?.children?.filter((item) => item.title.uz === params.districts?.[0])
        .map((item) => Number(item.id)) ?? [],
  };

  console.log({ defaultValues });

  const { handleSubmit, control, watch } = useForm<FormValues>({
    defaultValues,
  });

  const values = watch();

  const districts =
    locations.find((region) => `${region.id}` === `${values.regions?.[0] ?? 0}`)
      ?.children ?? [];

  const onSubmit = (data: FormValues) => {
    const { date, ...rest } = data;

    const selectedRegion = locations.filter(
      (item) => item.id == data.regions?.[0]
    )[0]?.title?.uz;

    const selectedDistrict = districts.filter(
      (item) => item.id == data.districts?.[0]
    )[0]?.title?.uz;

    const params = {
      ...rest,
      from: data.date?.from ? format(data.date.from, "yyyy-MM-dd") : undefined,
      to: data.date?.to ? format(data.date.to, "yyyy-MM-dd") : undefined,
      regions: selectedRegion ? [selectedRegion] : [],
      districts: selectedDistrict ? [selectedDistrict] : [],
    };

    redirectWithParams({ params });
  };

  const handleOpenChange = (open: boolean) => {
    setOpen(open);
  };

  return (
    <DropdownMenu open={open} onOpenChange={handleOpenChange}>
      <DropdownMenuTrigger asChild>
        <Button size="lg" variant="secondary">
          Filter
          <FilterIcon className="size-6 text-primary" />
        </Button>
      </DropdownMenuTrigger>
      <DropdownMenuContent align="end">
        <form onSubmit={handleSubmit(onSubmit)} className="flex flex-col gap-2">
          <Controller
            control={control}
            name="date"
            render={({ field }) => (
              <RangeDatePickerField
                popoverContentProps={{ align: "end" }}
                date={field.value}
                setDate={(date) => field.onChange(date)}
                placeholder="Dan - Gacha"
              />
            )}
          />
          <Controller
            control={control}
            name="status"
            render={({ field }) => (
              <SelectField
                placeholder="Status"
                options={STATUS_TYPES}
                value={field.value}
                onValueChange={(value) => field.onChange(value)}
              />
            )}
          />
          <Controller
            control={control}
            name="type"
            render={({ field }) => (
              <SelectField
                placeholder="Mulk turi"
                options={PROPERTY_TYPES}
                value={field.value}
                onValueChange={(value) => field.onChange(value)}
              />
            )}
          />
          {categories.length > 0 && (
            <Controller
              control={control}
              name="categoryIds"
              render={({ field }) => (
                <MultiSelectField
                  values={field.value ?? []}
                  onChange={(value) => field.onChange(value)}
                  options={categories.map((category) => ({
                    label: category.title.uz,
                    value: category.id.toString(),
                  }))}
                  placeholder="Mulk kategoriyasi"
                />
              )}
            />
          )}
          {values.type && (
            <Controller
              control={control}
              name="deal_type"
              render={({ field }) => (
                <SelectField
                  placeholder="E’lon turi"
                  options={types
                    .filter((type) => type.category.type === values.type)
                    .map((type) => ({
                      label:
                        ANNOUNCEMENT_TYPES.find(
                          (item) =>
                            item.value ===
                            `${type.category.type}_${type.deal_type}`
                        )?.label ?? "",
                      value: type.deal_type,
                    }))}
                  value={field.value}
                  onValueChange={(value) => field.onChange(value)}
                />
              )}
            />
          )}
          {locations.length > 0 && (
            <Controller
              control={control}
              name="regions"
              render={({ field }) => (
                <SelectField
                  placeholder="Hudud"
                  options={locations.map((location) => ({
                    label: location.title.uz,
                    value: location.id.toString(),
                  }))}
                  value={field.value?.[0]?.toString() ?? ""}
                  onValueChange={(value) => field.onChange([value])}
                />
              )}
            />
          )}
          {locations.length > 0 && districts.length > 0 && (
            <Controller
              control={control}
              name="districts"
              render={({ field }) => (
                <SelectField
                  placeholder="Tuman/Shaxar"
                  options={districts.map((district) => ({
                    label: district.title.uz,
                    value: district.id.toString(),
                  }))}
                  searchable={true}
                  value={field.value?.[0]?.toString() ?? ""}
                  onValueChange={(value) => field.onChange([value])}
                />
              )}
            />
          )}
          <div className="flex gap-2 mt-4">
            <Button size="lg" variant="secondary" className="w-max" asChild>
              <a href={url.redirect}>Bekor qilish</a>
            </Button>
            <Button type="submit" size="lg" className="w-max">
              Filterni qo'llash
            </Button>
          </div>
        </form>
      </DropdownMenuContent>
    </DropdownMenu>
  );
};

export default FilterButton;
