import React, { useRef } from "react";
import { IMapState } from "yandex-maps";
import {
  YMaps,
  Map as YandexMap,
  ZoomControl,
  ObjectManager,
} from "@pbe/react-yandex-maps";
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

  const mapRef = useRef<ymaps.Map | null>(null);

  return (
    <div
      className={cn("h-full rounded-[8px] overflow-hidden relative", className)}
    >
      <YMaps query={{ lang: "ru_RU" }}>
        <YandexMap
          defaultState={state}
          className={cn("h-full rounded-[8px] overflow-hidden", className)}
          instanceRef={(ref) => {
            if (ref) {
              mapRef.current = ref;
              ref.behaviors.disable("scrollZoom");
            }
          }}
        >
          <ZoomControl options={{ position: { right: 10, top: 10 } }} />
          <ObjectManager
            options={{
              clusterize: true,
              gridSize: 32,
            }}
            objects={{
              openBalloonOnClick: true,
              preset: "islands#greenDotIcon",
            }}
            clusters={{
              preset: "islands#redClusterIcons",
            }}
            defaultFeatures={[
              {
                type: "Feature",
                id: 1,
                geometry: {
                  type: "Point",
                  coordinates: [55.7558, 37.6173], // Red Square
                },
                properties: {
                  balloonContent: `<div class="flex flex-col gap-2 bg-red-300"><h2>Red Square</h2><p>Moscow's main square</p></div>`,
                  hintContent: "Moscow's main square",
                },
              },
              {
                type: "Feature",
                id: 2,
                geometry: {
                  type: "Point",
                  coordinates: [55.7517, 37.6068], // Kremlin
                },
                properties: {
                  balloonContent: "Kremlin",
                  hintContent: "Moscow Kremlin",
                },
              },
              {
                type: "Feature",
                id: 3,
                geometry: {
                  type: "Point",
                  coordinates: [55.7539, 37.6208], // Bolshoi Theatre
                },
                properties: {
                  balloonContent: "Bolshoi Theatre",
                  hintContent: "Famous opera house",
                },
              },
              {
                type: "Feature",
                id: 4,
                geometry: {
                  type: "Point",
                  coordinates: [55.752, 37.6176], // GUM
                },
                properties: {
                  balloonContent: "GUM Department Store",
                  hintContent: "Historic shopping center",
                },
              },
              {
                type: "Feature",
                id: 5,
                geometry: {
                  type: "Point",
                  coordinates: [55.7505, 37.6184], // St. Basil's Cathedral
                },
                properties: {
                  balloonContent: "St. Basil's Cathedral",
                  hintContent: "Iconic cathedral",
                },
              },
            ]}
            modules={[
              "objectManager.addon.objectsBalloon",
              "objectManager.addon.objectsHint",
            ]}
          />
        </YandexMap>
      </YMaps>
    </div>
  );
};

export default Map;
