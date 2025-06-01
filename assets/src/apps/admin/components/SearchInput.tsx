import Input from "@/components/ui/input";
import { SearchIcon, XIcon } from "@/components/Icons";
import React, { useCallback, useState } from "react";
import { debounce } from "lodash";

type Props = {
  name: string;
};

const SearchInput = ({ name }: Props) => {
  const initialSearchParams = new URLSearchParams(window.location.search).get(
    name
  );
  const [value, setValue] = useState<string>(initialSearchParams || "");

  const debouncedSearch = useCallback(
    debounce((value: string) => {
      const url = new URL(window.location.href);
      url.searchParams.set(name, value);
      window.history.pushState({}, "", url);
    }, 500),
    []
  );

  const onChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const value = e.target.value;
    setValue(value);
    debouncedSearch(value);
  };

  const onClear = () => {
    setValue("");
    debouncedSearch("");
  };

  return (
    <div className="relative">
      <Input
        name={name}
        className="h-10 w-10 !py-2 focus:w-64 bg-primary-foreground border-primary-foreground [&:not(:placeholder-shown)]:w-64 [&:not(:placeholder-shown)]:pr-10 transition-[width] duration-200 ease-in-out"
        value={value}
        onChange={onChange}
      />
      {value ? (
        <span
          className="absolute right-2 top-1/2 -translate-y-1/2 cursor-pointer"
          onClick={onClear}
        >
          <XIcon className="size-6 text-primary" />
        </span>
      ) : (
        <span
          className="absolute right-2 top-1/2 -translate-y-1/2 pointer-events-none"
        >
          <SearchIcon className="size-6 text-primary" />
        </span>
      )}
    </div>
  );
};

export default SearchInput;
