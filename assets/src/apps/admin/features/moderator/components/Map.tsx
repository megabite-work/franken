import React from "react";
import { YMaps, Map as YandexMap, Placemark } from "@pbe/react-yandex-maps";
import { cn } from "@/lib/utils";

type Props = {
  className?: string;
  location?: {
    latitude: number;
    longitude: number;
  };
};

const Map = ({ className, location }: Props) => {
  if (!location) return null;

  const state = {
    zoom: 13,
    center: [location?.latitude, location?.longitude],
  };

  return (
    <div className={cn("h-[100px] rounded-[8px] overflow-hidden", className)}>
      <YMaps>
        <YandexMap
          defaultState={state}
          className={cn("h-[100px] rounded-[8px] overflow-hidden", className)}
        >
          <Placemark geometry={state.center} />
        </YandexMap>
      </YMaps>
    </div>
  );
};

export default Map;
