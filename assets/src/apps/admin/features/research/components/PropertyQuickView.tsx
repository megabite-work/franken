import React from "react";
import {  MapIcon } from "@/components/Icons";
import Button from "@/components/ui/button";
import PropertyCard from "./PropertyCard";

type Props = {
  redirectPath: string;
};

const PropertyQuickView = ({ redirectPath }: Props) => {
  return (
    <>
      <ul className="grid grid-cols-3 gap-10">
        {[1, 2].map((_item, index) => (
          <li key={index}>
            <PropertyCard />
          </li>
        ))}
      </ul>
      <div className="flex items-center gap-4 mt-12 w-max">
        <Button variant="secondary" className="w-max" asChild size="lg">
          <a href={redirectPath}>Barcha natijalarni ko’rsatish (434)</a>
        </Button>
        <Button
          variant="outline"
          className="w-max border-primary text-primary hover:text-primary hover:bg-primary/5"
          asChild
          size="lg"
        >
          <a href={redirectPath}>
            <MapIcon className="size-6 text-primary" />
            Xaritadan ko’rish
          </a>
        </Button>
      </div>
    </>
  );
};

export default PropertyQuickView;
