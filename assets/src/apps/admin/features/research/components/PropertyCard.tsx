import React from "react";
import { LocationPinIcon } from "@/components/Icons";
import PropertyCardCarousel from "./PropertyCardCarousel";
import { cn } from "@/lib/utils";

type Props = {
  isDetailed?: boolean;
};

const PropertyCard = ({ isDetailed = false }: Props) => {
  return (
    <div className="flex flex-col gap-5">
      <h4 className="heading-4">Eng arzon ko’chmas mulk</h4>
      <div>
        <PropertyCardCarousel />
        <div className={cn("p-0", { "p-3": isDetailed })}>
          {isDetailed ? (
            <>
              <h3 className="heading-3">198 000 000</h3>
              <div className="flex items-center gap-1 mt-[2px]">
                <p className="paragraph-xs text-muted truncate">
                  Toshkent sh, Shayxontoxur, bugun 14:12
                </p>
              </div>
            </>
          ) : (
            <>
              <div className="flex items-center gap-1 mt-2">
                <LocationPinIcon />
                <p className="paragraph-xs text-muted truncate">
                  Samarqand, Ishtixon, 12-aprel 2025
                </p>
              </div>
              <h3 className="heading-3 mt-1.5">198 000 000</h3>
            </>
          )}
          <div
            className={cn("border-t border-input mt-2 flex", {
              "mt-3": isDetailed,
            })}
          >
            <p className="text-[14px] leading-[120%] font-semibold py-1.5 pr-4">
              2 xonalik
            </p>
            <p className="text-[14px] leading-[120%] font-semibold py-1.5 px-4 border-x border-input">
              78 m2
            </p>
            <p className="text-[14px] leading-[120%] font-semibold py-1.5 pl-4">
              7-qavat{" "}
              <span className="text-muted font-normal">/ 9-qavatlik</span>
            </p>
          </div>
          <div
            className={cn("flex items-center justify-between gap-2 mt-2", {
              "mt-3": isDetailed,
            })}
          >
            <p className="paragraph-sm text-muted">
              Ilova e’lonlari o’rtacha narxidan 4% ga qimmat.
            </p>
            <a
              href="#"
              className="paragraph-sm text-primary underline font-semibold"
            >
              Batafsil
            </a>
          </div>
        </div>
      </div>
    </div>
  );
};

export default PropertyCard;
