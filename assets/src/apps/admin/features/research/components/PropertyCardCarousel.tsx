import React, { useEffect, useRef, useState } from "react";
import { VirtualTourIcon } from "@/components/Icons";
import { Card, CardContent } from "@/components/ui/card";
import {
  Carousel,
  CarouselApi,
  CarouselContent,
  CarouselItem,
} from "@/components/ui/carousel";
import { cn } from "@/lib/utils";

const PropertyCardCarousel = () => {
  const [activeIndex, setActiveIndex] = useState(0);
  const carouselRef = useRef<CarouselApi | null>(null);

  useEffect(() => {
    const carousel = carouselRef.current;

    if (!carousel) return;

    const onSelect = () => {
      const index = carousel.selectedScrollSnap();
      setActiveIndex(index);
    };

    onSelect(); // set initial index
    carousel.on("select", onSelect);

    return () => {
      carousel.off("select", onSelect);
    };
  }, [carouselRef.current]);

  const handleIndicatorClick = (index: number) => {
    carouselRef.current?.scrollTo(index);
    setActiveIndex(index);
  };

  return (
    <Carousel
      className="w-full relative"
      setApi={(api) => (carouselRef.current = api)}
    >
      <CarouselContent>
        {Array.from({ length: 5 }).map((_, index) => (
          <CarouselItem key={index}>
            <Card className="rounded-sm shadow-none border-none p-0">
              <CardContent className="p-0 relative">
                <img
                  src={`https://flowbite.s3.amazonaws.com/docs/gallery/square/image-${
                    index + 1
                  }.jpg`}
                  alt="Real estate"
                  className="h-[152px] w-full object-cover rounded-sm"
                  loading="lazy"
                />
                <span className="absolute top-2 right-2 w-10 h-10 flex items-center justify-center rounded-sm bg-[#131214B2]">
                  <VirtualTourIcon className="size-6 text-white" />
                </span>
              </CardContent>
            </Card>
          </CarouselItem>
        ))}
      </CarouselContent>
      <ul className="flex gap-2 absolute bottom-2 left-1/2 -translate-x-1/2">
        {Array.from({ length: 5 }).map((_, index) => (
          <li
            key={index}
            className={cn(
              "w-2 h-2 rounded-xs bg-input-border-disabled/70",
              activeIndex === index && "bg-input/70"
            )}
            onClick={() => handleIndicatorClick(index)}
          ></li>
        ))}
      </ul>
    </Carousel>
  );
};

export default PropertyCardCarousel;
