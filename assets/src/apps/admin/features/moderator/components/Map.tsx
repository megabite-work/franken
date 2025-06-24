import React from "react";
import { IMapState } from "yandex-maps";
import { YMaps, Map as YandexMap, Placemark } from "@pbe/react-yandex-maps";
import { cn } from "@/lib/utils";

type Props = {
  className?: string;
  defaultState?: IMapState;
};

const Map = ({ className, defaultState }: Props) => {
  const state = {
    center: [55.751574, 37.573856],
    zoom: 13,
    ...defaultState,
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
