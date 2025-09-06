import React, { useState, useEffect } from "react";
import Cropper from "react-easy-crop";
import { Dialog, DialogContent, DialogTitle } from "@/components/ui/dialog";
import { VisuallyHidden } from "@radix-ui/react-visually-hidden";
import Button from "@/components/ui/button";
import { cn } from "@/lib/utils";
import { ImageIcon, Trash2Icon } from "@/components/Icons";
import apiClient from "@/utils/api";

type Props = {
  className?: string;
  aspect?: number;
  uploadUrl?: string;
  initialUploadedFile?: string;
  onUploadedFileChange?: (file: string) => void;
};

const UploadFile = ({
  className = "h-[600px] aspect-square",
  aspect = 1,
  uploadUrl = "/web/admin/files",
  initialUploadedFile,
  onUploadedFileChange,
}: Props) => {
  const [isLoading, setIsLoading] = useState<boolean>(false);
  const [isModalOpen, setIsModalOpen] = useState<boolean>(false);
  const [showCropper, setShowCropper] = useState<boolean>(false);
  const [imageSrc, setImageSrc] = useState<string | null>(null);

  const [crop, setCrop] = useState<{ x: number; y: number }>({ x: 0, y: 0 });
  const [zoom, setZoom] = useState<number>(1);
  const [croppedAreaPixels, setCroppedAreaPixels] = useState<{
    x: number;
    y: number;
    width: number;
    height: number;
  } | null>(null);
  const [croppedImage, setCroppedImage] = useState<string | null>(null);
  const [croppedBlob, setCroppedBlob] = useState<Blob | null>(null);
  const [uploadedFile, setUploadedFile] = useState<string | null>(
    initialUploadedFile || null
  );

  const uploadFile = (fileBlob: Blob) => {
    if (!uploadUrl) return;

    const formData = new FormData();
    formData.append(
      "files[]",
      new File([fileBlob], "image.png", { type: "image/png" })
    );

    setIsLoading(true);

    apiClient
      .post<{ data: string[] }>(uploadUrl, formData, {
        headers: { "Content-Type": "multipart/form-data" },
      })
      .then((res) => {
        const { data } = res.data;
        const file = data[0];
        onUploadedFileChange?.(file);
        setUploadedFile(file);
        setIsModalOpen(false);
        setCroppedImage(null);
      })
      .catch(() => {})
      .finally(() => {
        setIsLoading(false);
      });
  };

  const onCropComplete = (
    _croppedArea: {
      x: number;
      y: number;
      width: number;
      height: number;
    },
    croppedAreaPixels: {
      x: number;
      y: number;
      width: number;
      height: number;
    }
  ) => {
    setCroppedAreaPixels(croppedAreaPixels);
  };

  const showCroppedImage = async () => {
    if (!imageSrc || !croppedAreaPixels) return;

    try {
      const croppedBlob = await getCroppedImg(imageSrc, croppedAreaPixels);
      if (croppedBlob) {
        const previewUrl = URL.createObjectURL(croppedBlob);
        setCroppedImage(previewUrl);
        setCroppedBlob(croppedBlob);
      }
    } catch (e) {
      console.error("Crop error:", e);
    }
  };

  const onFileChange = async (e: React.ChangeEvent<HTMLInputElement>) => {
    if (e.target.files && e.target.files.length > 0) {
      const file = e.target.files[0];
      const imageDataUrl = await readFile(file);
      setImageSrc(imageDataUrl as string);
      setIsModalOpen(true);
    }
  };

  const onComplete = (blob: Blob) => {
    uploadFile(blob);
  };

  const onCancel = () => {
    setIsModalOpen(false);
  };

  const onDelete = () => {
    setUploadedFile?.(null);
  };

  const onClear = () => {
    setCroppedAreaPixels(null);
    setCroppedImage(null);
    setCroppedBlob(null);
  };

  useEffect(() => {
    if (isModalOpen) {
      const timeout = setTimeout(() => setShowCropper(true), 300);
      return () => clearTimeout(timeout);
    } else {
      setShowCropper(false);
    }
  }, [isModalOpen]);

  return (
    <>
      {imageSrc && (
        <>
          <Dialog open={isModalOpen} onOpenChange={setIsModalOpen}>
            <DialogContent
              onPointerDownOutside={(e) => e.preventDefault()}
              aria-describedby={undefined}
              showCloseButton={false}
              className="max-w-max sm:max-w-max"
            >
              <VisuallyHidden>
                <DialogTitle>Crop image</DialogTitle>
              </VisuallyHidden>
              {croppedImage ? (
                <div className="flex flex-col gap-4">
                  <div
                    className={cn("relative bg-primary-foreground", className)}
                  >
                    <img
                      src={croppedImage}
                      alt="cropped"
                      className="w-full h-full object-cover"
                    />
                  </div>
                  <div className="flex items-center justify-between gap-4">
                    <div className="flex-1">
                      <Button
                        type="button"
                        size="lg"
                        onClick={() => {
                          if (croppedBlob) {
                            onComplete(croppedBlob);
                          }
                        }}
                        disabled={isLoading}
                      >
                        {isLoading ? "Yuklanmoqda..." : "Tasdiqlash"}
                      </Button>
                    </div>
                    <div className="flex-1">
                      <Button
                        type="button"
                        variant="secondary"
                        size="lg"
                        onClick={onClear}
                      >
                        Tozalash
                      </Button>
                    </div>
                  </div>
                </div>
              ) : (
                <div className="flex flex-col gap-4">
                  <div className={cn("relative overflow-hidden", className)}>
                    {showCropper ? (
                      <Cropper
                        image={imageSrc}
                        crop={crop}
                        zoom={zoom}
                        aspect={aspect}
                        onCropChange={setCrop}
                        onCropComplete={onCropComplete}
                        onZoomChange={setZoom}
                      />
                    ) : (
                      <div className="h-full w-full animate-pulse bg-muted rounded-lg flex items-center justify-center"></div>
                    )}
                  </div>
                  <div className="flex items-center justify-between gap-4">
                    <div className="flex-1">
                      <Button
                        type="button"
                        size="lg"
                        onClick={showCroppedImage}
                      >
                        Qirqish
                      </Button>
                    </div>
                    <div className="flex-1">
                      <Button
                        type="button"
                        variant="secondary"
                        size="lg"
                        onClick={onCancel}
                      >
                        Bekor qilish
                      </Button>
                    </div>
                  </div>
                </div>
              )}
            </DialogContent>
          </Dialog>
        </>
      )}
      {uploadedFile ? (
        <div className="flex flex-col gap-3">
          <div className="relative w-[374px] h-30 rounded-[8px] overflow-hidden">
            <img
              src={uploadedFile}
              alt="Uploaded file"
              className="h-full w-full object-cover"
            />
            <Button
              size="icon"
              className="absolute bottom-3 right-3"
              type="button"
              onClick={onDelete}
            >
              <Trash2Icon className="text-white size-6" />
            </Button>
          </div>
          <UploadButton
            label="O'zgartirish"
            onFileChange={(e) => {
              const file = e.target.files?.[0];

              // if (file) {
              // }
              onFileChange(e);

              e.target.value = "";
            }}
          />
        </div>
      ) : (
        <div className="flex gap-6">
          <div className="h-30 w-30 shrink-0 rounded-[14px] bg-primary-foreground flex items-center justify-center">
            <ImageIcon className="size-[42px] text-primary" />
          </div>
          <div className="w-[305px] flex flex-col gap-4">
            <p className="text-sm leading-[150%] text-muted">
              Rasm 600x600 hajmda hamda JPG,PNG yoki GIF formatda bo’lishi
              kerak.
            </p>
            <div className="w-full">
              <UploadButton label="Rasm yuklash" onFileChange={onFileChange} />
            </div>
          </div>
        </div>
      )}
    </>
  );
};

export default UploadFile;

const UploadButton = ({
  label,
  onFileChange,
}: {
  label: string;
  onFileChange: (e: React.ChangeEvent<HTMLInputElement>) => void;
}) => {
  return (
    <div>
      <input
        type="file"
        onChange={onFileChange}
        accept="image/*"
        className="hidden"
        id="image-upload"
      />
      <label
        htmlFor="image-upload"
        className="px-6 py-3 inline-flex items-center justify-center h-10 bg-primary text-white leading-none rounded-full hover:bg-primary/90 cursor-pointer"
      >
        {label}
      </label>
    </div>
  );
};

function readFile(file: File) {
  return new Promise((resolve) => {
    const reader = new FileReader();
    reader.addEventListener("load", () => resolve(reader.result), false);
    reader.readAsDataURL(file);
  });
}

export const createImage = (url: string): Promise<HTMLImageElement> =>
  new Promise((resolve, reject) => {
    const image = new Image();
    image.addEventListener("load", () => resolve(image));
    image.addEventListener("error", (error) => reject(error));
    image.setAttribute("crossOrigin", "anonymous"); // needed to avoid cross-origin issues on CodeSandbox
    image.src = url;
  });

export function getRadianAngle(degreeValue: number) {
  return (degreeValue * Math.PI) / 180;
}

/**
 * Returns the new bounding area of a rotated rectangle.
 */
export function rotateSize(width: number, height: number, rotation: number) {
  const rotRad = getRadianAngle(rotation);

  return {
    width:
      Math.abs(Math.cos(rotRad) * width) + Math.abs(Math.sin(rotRad) * height),
    height:
      Math.abs(Math.sin(rotRad) * width) + Math.abs(Math.cos(rotRad) * height),
  };
}

export async function getCroppedImg(
  imageSrc: string,
  pixelCrop: any,
  rotation = 0,
  flip = { horizontal: false, vertical: false }
): Promise<Blob | null> {
  const image = await createImage(imageSrc);
  const canvas = document.createElement("canvas");
  const ctx = canvas.getContext("2d");

  if (!ctx) {
    return null;
  }

  const rotRad = getRadianAngle(rotation);

  // calculate bounding box of the rotated image
  const { width: bBoxWidth, height: bBoxHeight } = rotateSize(
    image.width,
    image.height,
    rotation
  );

  // set canvas size to match the bounding box
  canvas.width = bBoxWidth;
  canvas.height = bBoxHeight;

  // translate canvas context to a central location to allow rotating and flipping around the center
  ctx.translate(bBoxWidth / 2, bBoxHeight / 2);
  ctx.rotate(rotRad);
  ctx.scale(flip.horizontal ? -1 : 1, flip.vertical ? -1 : 1);
  ctx.translate(-image.width / 2, -image.height / 2);

  // draw rotated image
  ctx.drawImage(image, 0, 0);

  const croppedCanvas = document.createElement("canvas");

  const croppedCtx = croppedCanvas.getContext("2d");

  if (!croppedCtx) {
    return null;
  }

  // Set the size of the cropped canvas
  croppedCanvas.width = pixelCrop.width;
  croppedCanvas.height = pixelCrop.height;

  // Draw the cropped image onto the new canvas
  croppedCtx.drawImage(
    canvas,
    pixelCrop.x,
    pixelCrop.y,
    pixelCrop.width,
    pixelCrop.height,
    0,
    0,
    pixelCrop.width,
    pixelCrop.height
  );

  // As Base64 string
  // return croppedCanvas.toDataURL('image/jpeg');

  // As a blob
  return new Promise((resolve, reject) => {
    croppedCanvas.toBlob((blob) => {
      if (!blob) {
        reject(new Error("Canvas is empty"));
        return;
      }
      resolve(blob);
    }, "image/png");
  });
}
